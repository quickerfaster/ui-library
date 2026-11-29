<?php

namespace QuickerFaster\UILibrary\Http\Livewire;

use Livewire\Component;
use QuickerFaster\UILibrary\Models\UserFeedback;
use Illuminate\Support\Facades\Auth;

class FeedbackForm extends Component
{
    public string $category = '';
    public string $subject = '';
    public string $description = '';
    public bool $isAnonymous = false;
    public bool $submitted = false;

    protected $rules = [
        'category'    => 'required|string|in:issue,suggestion,question,complaint',
        'subject'     => 'required|string|max:255',
        'description' => 'required|string|min:10|max:2000',
        'isAnonymous' => 'boolean',
    ];

    protected $messages = [
        'category.required'    => 'Please select a category.',
        'subject.required'     => 'Please enter a subject.',
        'description.required' => 'Please describe your feedback.',
        'description.min'      => 'Description must be at least 10 characters.',
    ];

    public function submit(): void
    {
        $this->validate();

        UserFeedback::create([
            'user_id'      => $this->isAnonymous ? null : Auth::id(),
            'company_id'   => Auth::user()?->company_id ?? null,
            'category'     => $this->category,
            'subject'      => $this->subject,
            'description'  => $this->description,
            'is_anonymous' => $this->isAnonymous,
            'status'       => 'new',
        ]);

        $this->submitted = true;
    }

    public function render()
    {
        return view('qf::livewire.feedback-form');
    }
}
