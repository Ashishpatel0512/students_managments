<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'value'  => 0,
    'max'    => 100,
    'color'  => 'auto',   // auto | blue | green | amber | red
    'height' => '6px',
    'label'  => true,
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
    'value'  => 0,
    'max'    => 100,
    'color'  => 'auto',   // auto | blue | green | amber | red
    'height' => '6px',
    'label'  => true,
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars); ?>

<?php
$pct = $max > 0 ? min(100, round(($value / $max) * 100)) : 0;

if ($color === 'auto') {
    $barClass = match(true) {
        $pct >= 90 => 'prog-green',
        $pct >= 75 => 'prog-blue',
        $pct >= 60 => 'prog-amber',
        default    => 'prog-red',
    };
} else {
    $barClass = 'prog-' . $color;
}
?>

<div style="display:flex;align-items:center;gap:8px">
    <div class="progress" style="flex:1;height:<?php echo e($height); ?>">
        <div
            class="progress-bar <?php echo e($barClass); ?>"
            style="width:<?php echo e($pct); ?>%"
            role="progressbar"
            aria-valuenow="<?php echo e($value); ?>"
            aria-valuemin="0"
            aria-valuemax="<?php echo e($max); ?>">
        </div>
    </div>
    <?php if($label): ?>
        <span style="font-size:12px;color:var(--muted);min-width:34px;text-align:right"><?php echo e($value); ?>%</span>
    <?php endif; ?>
</div>
<?php /**PATH E:\studentsmanagments_laravel\eduvault-completee\resources\views/components/progress-bar.blade.php ENDPATH**/ ?>