<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'initials' => '?',
    'id'       => 0,
    'size'     => 'md',   // sm | md | lg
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
    'initials' => '?',
    'id'       => 0,
    'size'     => 'md',   // sm | md | lg
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars); ?>

<?php
$sizes = [
    'sm' => 'width:26px;height:26px;font-size:11px',
    'md' => 'width:34px;height:34px;font-size:13px',
    'lg' => 'width:56px;height:56px;font-size:20px;border-radius:12px',
];
$style = $sizes[$size] ?? $sizes['md'];
?>

<div class="avatar av-<?php echo e($id % 10); ?>" style="<?php echo e($style); ?>">
    <?php echo e(strtoupper($initials)); ?>

</div>
<?php /**PATH E:\studentsmanagments_laravel\eduvault-completee\resources\views/components/avatar.blade.php ENDPATH**/ ?>