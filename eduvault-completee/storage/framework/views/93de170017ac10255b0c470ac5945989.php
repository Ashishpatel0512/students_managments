<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'label'  => '',
    'value'  => '0',
    'sub'    => '',
    'color'  => 'blue',   // blue | green | amber | red | teal
    'icon'   => '',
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
    'label'  => '',
    'value'  => '0',
    'sub'    => '',
    'color'  => 'blue',   // blue | green | amber | red | teal
    'icon'   => '',
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars); ?>

<div class="stat-card">
    <div class="stat-icon-wrap <?php echo e($color); ?>">
        <?php echo $icon; ?>

    </div>
    <div class="stat-body">
        <div class="stat-label"><?php echo e($label); ?></div>
        <div class="stat-value"><?php echo e($value); ?></div>
        <?php if($sub): ?>
            <div class="stat-sub"><?php echo e($sub); ?></div>
        <?php endif; ?>
    </div>
</div>
<?php /**PATH E:\studentsmanagments_laravel\eduvault-completee\resources\views/components/stat-card.blade.php ENDPATH**/ ?>