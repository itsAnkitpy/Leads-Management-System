@props([
    'type' => 'primary',
    'size' => 'md',
    'rounded' => true,
])

@php
    $badgeClasses = 'badge ';
    $badgeClasses .= match($type) {
        'success' => 'badge-success',
        'warning' => 'badge-warning',
        'danger' => 'badge-danger',
        default => 'badge-primary',
    };
    
    if ($size === 'sm') {
        $badgeClasses .= ' text-xs px-2 py-0.5';
    } elseif ($size === 'lg') {
        $badgeClasses .= ' text-sm px-3 py-1';
    }
    
    if (!$rounded) {
        $badgeClasses = str_replace('rounded-full', 'rounded', $badgeClasses);
    }
@endphp

<span {{ $attributes->merge(['class' => $badgeClasses]) }}>
    {{ $slot }}
</span>

