<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'name' => 'modal',
    'title' => '',
    'size' => 'md',
    'show' => false,
]));

foreach ($attributes->all() as $__key => $__value) {
    if (in_array($__key, $__propNames)) {
        $$__key = $$__key ?? $__value;
    } else {
        $__newAttributes[$__key] = $__value;
    }
}

$attributes = new \Illuminate\View\ComponentAttributeBag($__newAttributes);

unset($__propNames);
unset($__newAttributes);

foreach (array_filter(([
    'name' => 'modal',
    'title' => '',
    'size' => 'md',
    'show' => false,
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars); ?>

<?php
    $sizeClasses = match($size) {
        'sm' => 'max-w-md',
        'lg' => 'max-w-4xl',
        'xl' => 'max-w-6xl',
        'full' => 'max-w-full mx-4',
        default => 'max-w-2xl',
    };
?>

<div
    x-data="{ show: <?php echo \Illuminate\Support\Js::from($show)->toHtml() ?> }"
    x-on:open-modal-<?php echo e($name); ?>.window="show = true"
    x-on:close-modal-<?php echo e($name); ?>.window="show = false"
    x-on:keydown.escape.window="show = false"
    x-show="show"
    x-cloak
    class="fixed inset-0 z-50 overflow-y-auto"
    style="display: none;"
>
    <!-- Backdrop -->
    <div
        x-show="show"
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        class="fixed inset-0 bg-secondary-900 bg-opacity-50"
        @click="show = false"
    ></div>

    <!-- Modal -->
    <div class="flex items-center justify-center min-h-screen p-4">
        <div
            x-show="show"
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 scale-95"
            x-transition:enter-end="opacity-100 scale-100"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100 scale-100"
            x-transition:leave-end="opacity-0 scale-95"
            <?php echo e($attributes->merge(['class' => "relative bg-white rounded-lg shadow-xl w-full {$sizeClasses}"])); ?>

            @click.stop
        >
            <!-- Header -->
            <?php if($title): ?>
                <div class="flex items-center justify-between px-6 py-4 border-b border-secondary-200">
                    <h3 class="text-lg font-semibold text-secondary-900"><?php echo e($title); ?></h3>
                    <button
                        type="button"
                        @click="show = false"
                        class="text-secondary-400 hover:text-secondary-600 transition-colors"
                    >
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>
            <?php endif; ?>

            <!-- Body -->
            <div class="px-6 py-4">
                <?php echo e($slot); ?>

            </div>
        </div>
    </div>
</div>

<?php /**PATH /Users/apple/projects/leadcheck-modern/resources/views/components/ui/modal.blade.php ENDPATH**/ ?>