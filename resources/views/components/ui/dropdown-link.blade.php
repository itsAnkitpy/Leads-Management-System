@props([
    'href' => '#',
    'icon' => null,
])

<a
    href="{{ $href }}"
    {{ $attributes->merge(['class' => 'flex items-center px-4 py-2 text-sm text-secondary-700 hover:bg-secondary-50 transition-colors']) }}
>
    @if($icon)
        <span class="mr-3">
            {!! $icon !!}
        </span>
    @endif
    {{ $slot }}
</a>

