@props([
    'responsive' => true,
])

@if($responsive)
    <div class="overflow-x-auto">
        <table {{ $attributes->merge(['class' => 'table']) }}>
            {{ $slot }}
        </table>
    </div>
@else
    <table {{ $attributes->merge(['class' => 'table']) }}>
        {{ $slot }}
    </table>
@endif

