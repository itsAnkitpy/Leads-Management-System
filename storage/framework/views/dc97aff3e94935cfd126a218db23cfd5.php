<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'href' => '#',
    'icon' => null,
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
    'href' => '#',
    'icon' => null,
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars); ?>

<a
    href="<?php echo e($href); ?>"
    <?php echo e($attributes->merge(['class' => 'flex items-center px-4 py-2 text-sm text-secondary-700 hover:bg-secondary-50 transition-colors'])); ?>

>
    <?php if($icon): ?>
        <span class="mr-3">
            <?php echo $icon; ?>

        </span>
    <?php endif; ?>
    <?php echo e($slot); ?>

</a>

<?php /**PATH /Users/apple/projects/leadcheck-modern/resources/views/components/ui/dropdown-link.blade.php ENDPATH**/ ?>