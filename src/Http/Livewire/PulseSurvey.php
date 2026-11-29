<?php

namespace QuickerFaster\UILibrary\Http\Livewire;

use Livewire\Component;
use QuickerFaster\UILibrary\Models\UserFeedback;
use Illuminate\Support\Facades\Auth;

class PulseSurvey extends Component
{
    public string $surveyKey;
    public string $question;
    public array $options;
    public bool $dismissed = false;
    public bool $submitted = false;

    public function mount(string $surveyKey, string $question, array $options): void
    {
        $this->surveyKey = $surveyKey;
        $this->question = $question;
        $this->options = $options;

        // Check if user already responded
        if (Auth::check()) {
            $exists = UserFeedback::where('user_id', Auth::id())
                ->where('subject', 'like', "Pulse: {$surveyKey}%")
                ->exists();

            if ($exists) {
                $this->submitted = true;
            }
        }
    }

    public function respond(string $value, string $emoji): void
    {
        if ($this->submitted || $this->dismissed) {
            return;
        }

        UserFeedback::create([
            'user_id'      => Auth::id(),
            'company_id'   => Auth::user()?->company_id ?? null,
            'category'     => 'suggestion',
            'subject'      => "Pulse: {$this->surveyKey} — {$value}",
            'description'  => "Pulse survey response: {$emoji} {$value} for '{$this->question}'",
            'is_anonymous' => false,
            'status'       => 'new',
        ]);

        $this->submitted = true;
    }

    public function dismiss(): void
    {
        $this->dismissed = true;
    }

    public function render()
    {
        return view('qf::livewire.pulse-survey');
    }
}
