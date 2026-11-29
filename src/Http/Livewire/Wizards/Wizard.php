<?php

namespace QuickerFaster\UILibrary\Http\Livewire\Wizards;

use Livewire\Component;
use Illuminate\Support\Str;
use QuickerFaster\UILibrary\Services\Config\Wizards\WizardConfigResolver;

class Wizard extends Component
{
    public string $configKey;           // e.g. "module.wizard_name"
    public string $wizardId;             // unique per user/session
    public array $steps = [];
    public array $models = [];
    public int $primaryModelId = 0;
    public array $completion = [];
    public int $currentStep = 0;
    public int $stepEnterCount = 0;      // incremented on each step navigation; used in :key to force fresh child component instances
    public array $stepData = [];         // stores record IDs per step index
    public array $createdRecordIds = []; // track all IDs created in this session
    public array $createdRecords = []; // each entry: ['model' => ModelClass, 'id' => id]

    public string $title = '';
    public string $description = '';
    public string $returnPath = '';

    /**
     * External preset data passed from the drawer/dashboard action card.
     * Merged with internal wizard linking data before being forwarded to WizardForm.
     */
    public array $presetData = [];

    public bool $feedbackSubmitted = false;
    public bool $showFeedbackDetail = false;
    public string $feedbackDetail = '';

    protected $listeners = [
        'stepFormSaved' => 'handleStepFormSaved',
        'cancelKeep' => 'cancelKeep',
        'cancelDelete' => 'cancelDelete',
    ];

    public string $isResumingDraft = 'false';

    public function mount(string $configKey, array $presetData = [], ?string $returnPath = null): void
    {
        $this->presetData = $presetData;

        $this->configKey = $configKey;
        $this->wizardId = 'wizard-' . md5($configKey . '-' . session()->getId());

        $resolver = new WizardConfigResolver($configKey);
        $this->steps = $resolver->getSteps();
        $this->models = $resolver->getModels();
        $this->completion = $resolver->getCompletion();
        $this->title = $resolver->getTitle();
        $this->description = $resolver->getDescription();
        $this->returnPath = $returnPath ?: $resolver->getReturnPath();

        // Check for resume draft query parameter
        $resumeRecordId = request()->query('resumeRecordId');
        if ($resumeRecordId && !empty($this->steps)) {
            $primaryModel = $this->models['primary'] ?? null;
            if ($primaryModel) {
                $draftRecord = $primaryModel::find($resumeRecordId);
                if ($draftRecord && ($draftRecord->status ?? '') === 'Draft') {
                    $this->stepData[0] = (int) $resumeRecordId;
                    $this->primaryModelId = (int) $resumeRecordId;
                    $this->createdRecords[] = ['model' => $primaryModel, 'id' => (int) $resumeRecordId];
                    $this->isResumingDraft = 'true';
                    $this->saveToSession();
                    return;
                }
            }
        }

        // Restore from session if exists
        if (session()->has($this->wizardId)) {
            $data = session()->get($this->wizardId);
            $this->stepData = $data['stepData'] ?? [];
            $this->currentStep = $data['currentStep'] ?? 0;
            $this->stepEnterCount = $data['stepEnterCount'] ?? 0;
            $this->createdRecords = $data['createdRecords'] ?? [];
            $this->primaryModelId = $data['primaryModelId'] ?? 0;
        }

    }

    public function goToStep(int $index): void
    {
        if ($index >= 0 && $index < count($this->steps)) {
            $this->currentStep = $index;
            $this->stepEnterCount++;
            $this->saveToSession();
        }
    }

    public function next(): void
    {
        $step = $this->steps[$this->currentStep] ?? null;
        if (!$step)
            return;

        if ($this->isFormStep($step)) {
            // Dispatch a single event with the step index
            $this->dispatch('saveStepForm', stepIndex: $this->currentStep);
        } else {
            $this->advance();
        }
    }

    public function previous(): void
    {
        if ($this->currentStep > 0) {
            $this->currentStep--;
            $this->stepEnterCount++;
            $this->saveToSession();
        }
    }

    public function cancel(): void
    {
        session()->forget($this->wizardId);
        $this->redirect($this->returnPath ?: '/');
    }

    public function finish(): void
    {
        $step = $this->steps[$this->currentStep] ?? null;

        // If the current (review) step is backed by a model and its record has
        // not been persisted yet, ask the step's form component to save first.
        // The form emits `stepFormSaved`, which advances and re-enters finish()
        // once the record exists. This keeps the review step's model in Draft
        // until completion is actually requested.
        if ($step && isset($step['model']) && !isset($this->stepData[$this->currentStep])) {
            $this->dispatch('saveStepForm', stepIndex: $this->currentStep);
            return;
        }

        // Trigger the Draft → Pending transition on the primary record and start
        // its workflow. The review step renders no WizardForm child component, so
        // the transition is performed here rather than delegated to a form.
        $this->completeWizard();

        session()->forget($this->wizardId);

        // Also clear any custom component session keys that use
        // the wizardId as a prefix (e.g. {wizardId}-step-one).
        $prefix = $this->wizardId . '-';
        foreach (session()->all() as $key => $value) {
            if (str_starts_with($key, $prefix)) {
                session()->forget($key);
            }
        }

        $this->currentStep = count($this->steps); // special index for completion
    }

    /**
     * Transition the wizard's primary record from Draft to Pending and start its
     * workflow. Mirrors WizardForm::completeWizard(), which cannot be used here
     * because the review step has no mounted form component to dispatch to.
     */
    protected function completeWizard(): void
    {
        $primary = $this->getPrimaryModelData();

        $primaryModelClass = $primary['class'] ?? ($this->models['primary'] ?? null);
        $recordId = $primary['id'] ?? (isset($this->primaryModelId) ? $this->primaryModelId : null);

        if (!$primaryModelClass || !$recordId) {
            return;
        }

        $record = $primaryModelClass::find($recordId);

        if (!$record || ($record->status ?? null) !== 'Draft') {
            return;
        }

        $record->update(['status' => 'Pending']);

        if ($record instanceof \QuickerFaster\UILibrary\Contracts\Workflow\Workflowable) {
            try {
                app(\QuickerFaster\UILibrary\Services\Workflow\WorkflowEngine::class)->start($record);
            } catch (\Throwable $e) {
                \Log::warning('Wizard: workflow start failed on complete', [
                    'error' => $e->getMessage(),
                ]);
            }
        }
    }

    public function handleStepFormSaved(int $recordId, int $stepIndex): void
    {
        $step = $this->steps[$stepIndex];

        // Store the record ID for this step (used by customComponent steps for document tracking)
        $this->stepData[$stepIndex] = $recordId;

        // Only track created records for model-backed steps
        if (isset($step['model'])) {
            $modelClass = $step['model'];
            $this->createdRecords[] = ['model' => $modelClass, 'id' => $recordId];
            if ($modelClass === $this->models["primary"]) // Keep the ref to the primaryModelId
                $this->primaryModelId = $recordId;
        }

        $this->saveToSession();
        $this->advance();
    }





    public function getPrimaryModelData(): array
    {
        foreach ($this->createdRecords as $createdRecord) {
            if ($createdRecord["model"] === $this->models["primary"]) {
                // Return immediately once the primary model is found
                return [
                    "class" => $createdRecord["model"],
                    "id" => $createdRecord["id"] // Assuming 'id' is the key for the record ID
                ];
            }
        }

        return []; // Return empty if not found
    }







    // In your Wizard component, enhance dispatchCompletionEvent to support multiple placeholders
    public function dispatchCompletionEvent(string $eventName, array $params): void
    {
        // Replace placeholders like {record_id}, {category_id} with actual record IDs
        $placeholders = [
            '{id}' => $this->primaryModelId,
            // '{record_id}' => $this->stepData[0] ?? null,   // assuming step 0 is Record
            // '{category_id}' => $this->stepData[1] ?? null, // assuming step 1 is Category
        ];

        array_walk_recursive($params, function (&$value) use ($placeholders) {
            if (is_string($value)) {
                $value = str_replace(array_keys($placeholders), array_values($placeholders), $value);
            }
        });

        $this->dispatch($eventName, ...array_values($params));
    }









    /**
     * Show the cancellation confirmation dialog.
     */
    public function confirmCancel(): void
    {
        $this->dispatch('showAlert', [
            'type' => 'confirm',
            'title' => 'Cancel Wizard?',
            'message' => 'Any data you have already saved will remain in the system. Do you want to keep it or delete all progress?',
            'icon' => 'fas fa-question-circle',
            'confirmText' => 'Keep Data',
            'cancelText' => 'Delete Progress',
            'confirmEvent' => 'cancelKeep',
            'cancelEvent' => 'cancelDelete',
        ]);

    }

    public function cancelKeep(): void
    {
        $this->redirect($this->returnPath ?: '/');
    }

    public function cancelDelete(): void
    {

        \DB::transaction(function () {
            foreach ($this->createdRecords as $record) {
                $modelClass = $record['model'];
                $instance = $modelClass::withTrashed()->find($record['id']);

                if ($instance) {
                    // Cancel any active workflows before force-deleting the record
                    if ($instance instanceof \QuickerFaster\UILibrary\Contracts\Workflow\Workflowable) {
                        try {
                            $workflow = $instance->workflows()
                                ->where('status', 'pending')
                                ->first();
                            if ($workflow) {
                                $workflow->update(['status' => 'cancelled']);
                            }
                        } catch (\Throwable $e) {
                            \Log::warning('Wizard: failed to cancel workflow', [
                                'error' => $e->getMessage(),
                            ]);
                        }
                    }

                    $instance->forceDelete();
                }
            }

        });
        session()->forget($this->wizardId);

        // Also clear any custom component session keys that use
        // the wizardId as a prefix (e.g. {wizardId}-step-one).
        $prefix = $this->wizardId . '-';
        foreach (session()->all() as $key => $value) {
            if (str_starts_with($key, $prefix)) {
                session()->forget($key);
            }
        }

        // Notify child components so they can clean up (e.g. delete DB drafts)
        $this->dispatch('wizardCancelled', wizardId: $this->wizardId);

        $this->redirect($this->returnPath ?: '/');
    }





    protected function advance(): void
    {
        if ($this->currentStep + 1 < count($this->steps)) {
            $this->currentStep++;
            $this->stepEnterCount++;
            $this->saveToSession();
        } else {
            // finish() clears the session and moves to the completion
            // screen. Do NOT re-save the session afterward, otherwise
            // the wizard would resume at the completion step on the
            // next visit instead of starting fresh.
            $this->finish();
        }
    }

    protected function isFormStep(array $step): bool
    {
        return (isset($step['model']) || isset($step['customComponent'])) && !isset($step['isReview']); // review step has no model
   }

    protected function getChildComponentId(): string
    {
        return 'step-form-' . $this->currentStep;
    }

    /**
     * Build preset data for the current step (e.g., foreign keys from previous steps).
     *
     * External preset data (from drawer/dashboard action cards) is merged in,
     * with internal wizard linking data taking precedence for the same keys.
     */
    public function getPresetDataForCurrentStep(): array
    {
        $step = $this->steps[$this->currentStep] ?? [];

        // Start with external preset data (e.g. employee_id from dashboard action card)
        $preset = $this->presetData;

        if (isset($step['requiresLink']) && $step['requiresLink']) {
            // Find the source step (isLinkSource = true)
            foreach ($this->steps as $index => $s) {
                if (isset($s['isLinkSource']) && $s['isLinkSource']) {
                    $sourceRecordId = $this->stepData[$index] ?? null;
                    if ($sourceRecordId) {
                        $linkFields = (new WizardConfigResolver($this->configKey))->getLinkFields();
                        $foreignKey = $linkFields['databaseField'] ?? 'record_id';
                        $preset[$foreignKey] = $sourceRecordId;
                    }
                    break;
                }
            }
        }

        return $preset;
    }

    /**
     * Convert a model class to a config key that ConfigResolver understands.
     * Assumes models are in App\Modules\{Module}\Models and config keys are like "module.resource".
     */
    protected function getModelConfigKey(string $modelClass): string
    {
        $parts = explode('\\', $modelClass);
        // Find the module name (after 'Modules')
        $moduleIndex = array_search('Modules', $parts) + 1;
        $module = strtolower($parts[$moduleIndex] ?? '');
        $modelName = Str::snake(class_basename($modelClass));
        return $module . '.' . $modelName;
    }

    protected function saveToSession(): void
    {
        session()->put($this->wizardId, [
            'stepData' => $this->stepData,
            'currentStep' => $this->currentStep,
            'stepEnterCount' => $this->stepEnterCount,
            'createdRecords' => $this->createdRecords,
            'primaryModelId' => $this->primaryModelId,
        ]);
    }


    public function submitFeedback(string $sentiment): void
    {
        if ($this->feedbackSubmitted) {
            return;
        }

        // If negative and no detail yet, show the textarea first
        if ($sentiment === 'negative' && !$this->showFeedbackDetail) {
            $this->showFeedbackDetail = true;
            return;
        }

        $category = $sentiment === 'positive' ? 'suggestion' : 'issue';
        $label = $sentiment === 'positive' ? '👍 Positive' : '👎 Negative';
        $description = "User rated their experience with '{$this->title}' wizard as {$sentiment}.";

        if (!empty($this->feedbackDetail)) {
            $description .= "\n\nAdditional details: {$this->feedbackDetail}";
        }

        \QuickerFaster\UILibrary\Models\UserFeedback::create([
            'user_id'      => auth()->id(),
            'company_id'   => auth()->user()?->company_id ?? null,
            'category'     => $category,
            'subject'      => "{$label} — {$this->title}",
            'description'  => $description,
            'is_anonymous' => false,
            'status'       => 'new',
        ]);

        $this->feedbackSubmitted = true;
    }

    public function render()
    {
        $currentStepConfig = $this->steps[$this->currentStep] ?? null;
        $isReviewStep = $currentStepConfig && !isset($currentStepConfig['model']) && !isset($currentStepConfig['customComponent']);

        return view('qf::livewire.wizards.wizard', [
            'currentStepConfig' => $currentStepConfig,
            'isReviewStep' => $isReviewStep,
            'showCompletion' => $this->currentStep === count($this->steps),
        ]);
    }
}