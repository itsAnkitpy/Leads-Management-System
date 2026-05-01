<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'type' => 'text',
    'name' => '',
    'id' => '',
    'label' => null,
    'error' => null,
    'required' => false,
    'placeholder' => '',
    'value' => '',
    'helpText' => null,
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
    'type' => 'text',
    'name' => '',
    'id' => '',
    'label' => null,
    'error' => null,
    'required' => false,
    'placeholder' => '',
    'value' => '',
    'helpText' => null,
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars); ?>

<?php
    $inputId = $id ?: $name;
    $hasError = !empty($error);
    $inputClasses = 'form-input ' . ($hasError ? 'border-danger-500 focus:ring-danger-500 focus:border-danger-500' : '');
?>

<div class="mb-4">
    <?php if($label): ?>
        <label for="<?php echo e($inputId); ?>" class="form-label">
            <?php echo e($label); ?>

            <?php if($required): ?>
                <span class="text-danger-500">*</span>
            <?php endif; ?>
        </label>
    <?php endif; ?>
    
    <input
        type="<?php echo e($type); ?>"
        name="<?php echo e($name); ?>"
        id="<?php echo e($inputId); ?>"
        value="<?php echo e(old($name, $value)); ?>"
        placeholder="<?php echo e($placeholder); ?>"
        <?php echo e($required ? 'required' : ''); ?>

        <?php echo e($attributes->merge(['class' => $inputClasses])); ?>

    />
    
    <?php if($helpText && !$hasError): ?>
        <p class="mt-1 text-sm text-secondary-500"><?php echo e($helpText); ?></p>
    <?php endif; ?>
    
    <?php if($hasError): ?>
        <p class="form-error"><?php echo e($error); ?></p>
    <?php endif; ?>
</div>

<?php /**PATH /Users/apple/projects/leadcheck-modern/resources/views/components/ui/input.blade.php ENDPATH**/ ?>