@props(['field', 'value', 'name', 'label', 'customAttributes' => []])
@php
    // Format Carbon instance for display in app timezone
    if ($value instanceof \Carbon\Carbon) {
        $displayValue = $value->copy()->setTimezone(config('app.timezone', 'UTC'))->format('Y-m-d H:i');
    } else {
        $displayValue = $value;
    }
@endphp
<div class="mb-3">
    <label for="{{ $name }}" class="form-label">{{ $label }}</label>
    <input type="text"
           {{ $attributes->merge($customAttributes)->merge([
               'class' => 'form-control datetimepicker ' . ($errors->has($name) ? 'is-invalid' : ''),
               'id' => $name,
               'name' => $name,
               'wire:model' => "fields.$name",
               'value' => old($name, $displayValue),
               'data-datetimepicker' => '',
               'readonly' => 'readonly',
           ]) }}
    >
    @error($name)
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
