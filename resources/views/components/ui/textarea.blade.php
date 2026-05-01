@props([
    'name' => '',
    'id' => '',
    'label' => null,
    'error' => null,
    'required' => false,
    'placeholder' => '',
    'value' => '',
    'rows' => 4,
    'helpText' => null,
])

@php
    $inputId = $id ?: $name;
    $hasError = !empty($error);
    $inputClasses = 'form-input ' . ($hasError ? 'border-danger-500 focus:ring-danger-500 focus:border-danger-500' : '');
@endphp

<div class="mb-4">
    @if($label)
        <label for="{{ $inputId }}" class="form-label">
            {{ $label }}
            @if($required)
                <span class="text-danger-500">*</span>
            @endif
        </label>
    @endif
    
    <textarea
        name="{{ $name }}"
        id="{{ $inputId }}"
        rows="{{ $rows }}"
        placeholder="{{ $placeholder }}"
        {{ $required ? 'required' : '' }}
        {{ $attributes->merge(['class' => $inputClasses]) }}
    >{{ old($name, $value) }}</textarea>
    
    @if($helpText && !$hasError)
        <p class="mt-1 text-sm text-secondary-500">{{ $helpText }}</p>
    @endif
    
    @if($hasError)
        <p class="form-error">{{ $error }}</p>
    @endif
</div>

