@livewire('qf.pulse-survey', [
    'surveyKey' => $data['survey_key'] ?? 'default',
    'question'  => $data['question'] ?? 'How satisfied are you with your work experience?',
    'options'   => $data['options'] ?? [
        ['value' => 'very_dissatisfied', 'emoji' => '😞', 'label' => 'Very Dissatisfied'],
        ['value' => 'dissatisfied',     'emoji' => '😐', 'label' => 'Dissatisfied'],
        ['value' => 'satisfied',        'emoji' => '😊', 'label' => 'Satisfied'],
        ['value' => 'very_satisfied',   'emoji' => '😍', 'label' => 'Very Satisfied'],
    ],
], key('pulse-survey-' . ($data['survey_key'] ?? 'default') . '-' . (auth()->id() ?? 0)))
