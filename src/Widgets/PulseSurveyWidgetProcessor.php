<?php

namespace QuickerFaster\UILibrary\Widgets;

class PulseSurveyWidgetProcessor
{
    public function process(array $definition): array
    {
        return [
            'type'        => 'pulse_survey',
            'title'       => $definition['title'] ?? 'Quick Survey',
            'icon'        => $definition['icon'] ?? 'fas fa-chart-bar',
            'color'       => $definition['color'] ?? 'primary',
            'width'       => $definition['width'] ?? 12,
            'question'    => $definition['question'] ?? 'How satisfied are you with your work experience?',
            'survey_key'  => $definition['survey_key'] ?? 'default',
            'options'     => $definition['options'] ?? [
                ['value' => 'very_dissatisfied', 'emoji' => '😞', 'label' => 'Very Dissatisfied'],
                ['value' => 'dissatisfied',     'emoji' => '😐', 'label' => 'Dissatisfied'],
                ['value' => 'satisfied',        'emoji' => '😊', 'label' => 'Satisfied'],
                ['value' => 'very_satisfied',   'emoji' => '😍', 'label' => 'Very Satisfied'],
            ],
        ];
    }
}
