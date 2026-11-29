@props(['field', 'value', 'name', 'label', 'customAttributes' => []])
@php
    if ($value instanceof \Carbon\Carbon) {
        $displayValue = $value->copy()->setTimezone(config('app.timezone', 'UTC'))->format('Y-m-d H:i');
    } else {
        $displayValue = $value;
    }
@endphp
<div class="mb-3"
     x-data="{ init() { if (typeof flatpickr !== 'undefined') { flatpickr(this.$refs.dtp, { enableTime: true, dateFormat: 'Y-m-d H:i', time_24hr: true, allowInput: true, utc: true, onChange: function(sel, dateStr) { $wire.set('fields.{{ $name }}', dateStr); } }); } } }"
     x-init="init()">
    <label for="{{ $name }}" class="form-label">{{ $label }}</label>
    <input type="text" x-ref="dtp"
           {{ $attributes->merge($customAttributes)->merge([
               'class' => 'form-control ' . ($errors->has($name) ? 'is-invalid' : ''),
               'id' => $name,
               'name' => $name,
               'value' => old($name, $displayValue),
           ]) }}
    >
    @error($name)
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
