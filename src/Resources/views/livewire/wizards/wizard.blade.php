<div class="wizard-page-wrapper d-flex justify-content-center py-5" style="min-height: 100vh; background-color: #f8f9fa;">
    <div class="wizard-container w-100" style="max-width: 750px; margin: 0 auto; padding: 0 20px;">

        @if ($showCompletion)
            {{-- Completion screen --}}
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center py-5">
                    <div class="mb-4">
                        <i class="fas fa-check-circle text-success fa-4x"></i>
                    </div>
                    <h3 class="fw-bold">{{ $completion['title'] ?? 'Completed!' }}</h3>
                    @include('qf::components.layouts.partials.company-title-suffix', ['asBadge' => true])
                    <p class="text-muted fs-5">{{ $completion['message'] ?? '' }}</p>

                    {{-- Micro-Feedback (Tier 2) — shown when wizard config has show_feedback: true --}}
                    @if (($completion['show_feedback'] ?? false) && !$feedbackSubmitted)
                        <div class="my-4 py-3 border-top border-bottom">
                            <p class="text-muted mb-2 fw-semibold">How was this experience?</p>

                            @if (!$showFeedbackDetail)
                                <button type="button" wire:click="submitFeedback('positive')"
                                    class="btn btn-outline-success btn-lg px-4 me-2">
                                    👍
                                </button>
                                <button type="button" wire:click="submitFeedback('negative')"
                                    class="btn btn-outline-danger btn-lg px-4">
                                    👎
                                </button>
                            @else
                                <p class="text-muted small mb-2">We're sorry to hear that. What went wrong?</p>
                                <textarea class="form-control mb-2" rows="2" wire:model="feedbackDetail"
                                    placeholder="Tell us more about your experience..."></textarea>
                                <button type="button" wire:click="submitFeedback('negative')"
                                    class="btn btn-primary btn-sm px-4 me-2">
                                    Submit Feedback
                                </button>
                                <button type="button" wire:click="$set('showFeedbackDetail', false)"
                                    class="btn btn-outline-secondary btn-sm px-3">
                                    Cancel
                                </button>
                            @endif
                        </div>
                    @endif

                    @if ($feedbackSubmitted)
                        <div class="my-4 py-3">
                            <p class="text-muted mb-0">
                                <i class="fas fa-heart text-danger me-1"></i> Thanks for your feedback!
                            </p>
                        </div>
                    @endif

                    <div class="mt-4">
                        @foreach ($completion['actions'] ?? [] as $action)
                            @if (isset($action['event']))
                                {{-- Button that dispatches Livewire event --}}
                                <button type="button"
                                    wire:click="dispatchCompletionEvent('{{ $action['event'] }}', {{ json_encode($action['eventParams']) }})"
                                    class="btn btn-lg {{ isset($action['primary']) && $action['primary'] ? 'btn-primary px-5' : 'btn-outline-secondary px-4' }} me-2">
                                    {{ $action['label'] }}
                                </button>
                            @elseif(isset($action['url']))
                                {{-- Standard link --}}
                                <a href="{{ str_replace('{id}', $primaryModelId, $action['url'] ?? '#') }}"
                                    class="btn btn-lg {{ isset($action['primary']) && $action['primary'] ? 'btn-primary px-5' : 'btn-outline-secondary px-4' }} me-2">
                                    {{ $action['label'] }}
                                </a>
                            @endif
                        @endforeach
                    </div>


                </div>
            </div>
        @else
            {{-- Global Wizard Context --}}
            <div class="text-center mb-5">
                <h5 class="text-primary fw-bold mb-1" style="letter-spacing: 0.5px;">{{ $title }}</h5>
                <p class="text-muted small mb-0">{{ $description }}</p>
            </div>

            {{-- Wizard Progress & Step Title --}}
            <div class="mb-4">
                <div class="d-flex justify-content-between align-items-end mb-2">
                    <div class="pb-3">
                        <span class="text-uppercase text-muted fw-bold" style="font-size: 0.75rem;">
                            Step {{ $currentStep + 1 }} of {{ count($steps) }}
                        </span>
                        <h2 class="fw-bold mb-0">{{ $steps[$currentStep]['title'] ?? 'Step' }}</h2>
                        @include('qf::components.layouts.partials.company-title-suffix', ['asBadge' => true])
                    </div>
                    <div class="text-muted small">
                        {{ round((($currentStep + 1) / count($steps)) * 100) }}% Complete
                    </div>
                </div>

                {{-- Progress bar --}}
                <div class="progress" style="height: 8px; background-color: #e9ecef; border-radius: 10px;">
                    <div class="progress-bar bg-primary shadow-none" role="progressbar"
                        style="width: {{ (($currentStep + 1) / count($steps)) * 100 }}%; border-radius: 10px; transition: width 0.4s ease;">
                    </div>
                </div>
            </div>

            {{-- Step content --}}
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body p-4 p-md-5">
                    @if ($isReviewStep)
                        @include('qf::livewire.wizards.partials.wizard-review', [
                            'stepData' => $stepData,
                            'steps' => $steps,
                            'configKey' => $configKey,
                            'currentStepConfig' => $currentStepConfig,
                        ])
                    @elseif (isset($steps[$currentStep]['customComponent']))
                        @php
                            $recordId = $stepData[$currentStep] ?? null;
                            $presetData = $this->getPresetDataForCurrentStep();
                        @endphp
                        @livewire(
                            $steps[$currentStep]['customComponent'],
                            [
                                'configKey' => $configKey,
                                'stepIndex' => $currentStep,
                                'recordId' => $recordId,
                                'primaryModelId' => $primaryModelId,
                                'presetData' => $presetData,
                                'wizardId' => $wizardId,
                            ],
                            key('custom-step-'.$currentStep.'-'.$stepEnterCount)
                        )
                    @else
                        @php
                            $step = $steps[$currentStep];
                            $modelConfigKey = $this->getModelConfigKey($step['model']);
                            $presetData = $this->getPresetDataForCurrentStep();
                            $stepGroups = $step['groups'] ?? [];
                            $recordId = $stepData[$currentStep] ?? null;
                            $customValidation = $step['customValidation'] ?? [];
                            $dynamicFields = $step['dynamicFields'] ?? [];
                        @endphp
                        @php
                            $formComponent = $step['formComponent'] ?? 'qf.wizard-form';
                            $draftSuccessMessage = $step['draftSuccessMessage'] ?? null;
                        @endphp
                        <livewire:dynamic-component
                            :component="$formComponent"
                            :configKey="$modelConfigKey"
                            :presetData="$presetData"
                            :stepIndex="$currentStep"
                            :stepGroups="$stepGroups"
                            :recordId="$recordId"
                            :customValidation="$customValidation"
                            :dynamicFields="$dynamicFields"
                            :draftSuccessMessage="$draftSuccessMessage"
                            :key="'step-form-'.$currentStep" />
                    @endif
                </div>
            </div>

            {{-- Navigation buttons --}}
            <div class="d-flex justify-content-between align-items-center mt-4">
                <button type="button" class="btn btn-link text-decoration-none text-muted fw-bold p-0"
                    @if ($currentStep > 0) wire:click="previous" @else disabled style="opacity:0" @endif>
                    <i class="fas fa-chevron-left me-1"></i> Back
                </button>

                <div class="d-flex align-items-center">
                    <button type="button" class="btn btn-link text-decoration-none text-danger me-4 fw-bold p-0"
                        wire:click="confirmCancel">
                        Cancel
                    </button>

                    @if ($isReviewStep)
                        <button type="button" class="btn btn-success btn-lg px-5 shadow-sm fw-bold"
                            wire:click="finish">
                            Complete Setup
                        </button>
                    @else
                        @if ($isResumingDraft === 'true')
                            <button type="button" class="btn btn-success btn-lg px-5 shadow-sm fw-bold" wire:click="next">
                                <i class="fas fa-paper-plane me-1"></i> Submit Request
                            </button>
                        @else
                            <button type="button" class="btn btn-primary btn-lg px-5 shadow-sm fw-bold" wire:click="next">
                                Save & Continue <i class="fas fa-chevron-right ms-2"></i>
                            </button>
                        @endif
                    @endif
                </div>
            </div>
        @endif
    </div>
</div>

{{-- Document upload event delegation.
     Attached here (wizard blade, loaded once) rather than in the
     leave-document-upload component blade because component scripts
     may not re-execute after wizard navigation destroys/recreates
     the child component. Document-level delegation is immune to
     DOM replacement. --}}
<script>
(function () {
    if (window.__qfWizardUploadDelegation) return;
    window.__qfWizardUploadDelegation = true;

    var _changeTimer = null;

    // Delegate change on #file-input with debounce (fallback —
    // primary handler is window.__qfProcessLeaveFile in navigation
    // layout, called via inline onchange).
    document.addEventListener('change', function (e) {
        if (!e.target || e.target.id !== 'file-input') return;
        var input = e.target;
        if (_changeTimer) clearTimeout(_changeTimer);
        _changeTimer = setTimeout(function () {
            _changeTimer = null;
            if (window.__qfProcessLeaveFile) window.__qfProcessLeaveFile(input);
        }, 300);
    });

    // Delegate click on #upload-zone → open file dialog
    document.addEventListener('click', function (e) {
        var zone = e.target.closest('#upload-zone');
        if (!zone) return;
        var input = document.getElementById('file-input');
        if (input && e.target !== input) input.click();
    });

    // Delegate drag-and-drop on #upload-zone
    document.addEventListener('dragover', function (e) {
        var zone = e.target.closest('#upload-zone');
        if (!zone) return;
        e.preventDefault();
        zone.style.borderColor = '#0d6efd';
        zone.style.background = 'rgba(13, 110, 253, 0.05)';
    });

    document.addEventListener('dragleave', function (e) {
        var zone = e.target.closest('#upload-zone');
        if (!zone) return;
        e.preventDefault();
        zone.style.borderColor = '#ccc';
        zone.style.background = '#fafbfc';
    });

    document.addEventListener('drop', function (e) {
        var zone = e.target.closest('#upload-zone');
        if (!zone) return;
        e.preventDefault();
        zone.style.borderColor = '#ccc';
        zone.style.background = '#fafbfc';

        var input = document.getElementById('file-input');
        if (e.dataTransfer.files && e.dataTransfer.files[0] && input) {
            var dt = new DataTransfer();
            dt.items.add(e.dataTransfer.files[0]);
            input.files = dt.files;
            input.dispatchEvent(new Event('change'));
        }
    });

    window.clearLeaveFile = function () {
        var input = document.getElementById('file-input');
        var info = document.getElementById('selected-file-info');
        if (input) input.value = '';
        if (info) info.style.display = 'none';
    };
})();
</script>
