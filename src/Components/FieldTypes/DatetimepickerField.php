<?php

namespace QuickerFaster\UILibrary\Components\FieldTypes;

use QuickerFaster\UILibrary\Contracts\FieldTypes\FieldType;
use QuickerFaster\UILibrary\Traits\FieldTypes\HasBladeRendering;

class DatetimepickerField implements FieldType
{
    use HasBladeRendering;

    protected string $name;
    protected array $definition;

    public function __construct(string $name, array $definition)
    {
        $this->name = $name;
        $this->definition = $definition;
    }

    public function renderForm($value = null): string
    {
        // Convert UTC to app timezone for display in the form
        if ($value instanceof \Carbon\Carbon) {
            $value = $value->copy()->setTimezone(config('app.timezone', 'UTC'))->format('Y-m-d H:i');
        }

        return $this->renderBlade('qf::components.fields.datetimepicker', [
            'field' => $this,
            'value' => $value,
            'name' => $this->name,
            'label' => $this->getLabel(),
            'customAttributes' => $this->definition['attributes'] ?? [],
        ]);
    }



    public function renderInlineEditor($value, $record, array $extra = []): string
    {
        $wireModel = $extra['wire:model'] ?? 'editedData.' . $extra['rowId'] . '.' . $this->name;
        return $this->renderBlade('qf::components.fields.inline-editor.datetime', [
            'name' => $this->name,
            'wireModel' => $wireModel,
            'value' => $value,
        ]);
    }



    public function renderTable($value, $record): string
    {
        if ($value instanceof \Carbon\Carbon) {
            // Only convert if the value is still in UTC (model accessor may have
            // already converted it to the user's timezone).
            if ($value->timezone->getName() === 'UTC') {
                $value = $value->copy()->setTimezone(config('app.timezone', 'UTC'));
            }
            return $value->format('Y-m-d H:i');
        }
        return e($value);
    }

    public function renderDetail($value, $record): string
    {
        if ($value instanceof \Carbon\Carbon) {
            if ($value->timezone->getName() === 'UTC') {
                $value = $value->copy()->setTimezone(config('app.timezone', 'UTC'));
            }
            return $value->format('F j, Y g:i A');
        }
        return e($value);
    }

    public function getValidationRules(): array
    {
        return isset($this->definition['validation']) ? [$this->name => $this->definition['validation']] : [];
    }

    public function getOptions(): array
    {
        return [];
    }

    public function isRelationship(): bool
    {
        return false;
    }

    public function getRelationshipConfig(): ?array
    {
        return null;
    }

    public function getLabel(): string
    {
        return $this->definition['label'] ?? ucfirst($this->name);
    }

    public function getName(): string
    {
        return $this->name;
    }
}
