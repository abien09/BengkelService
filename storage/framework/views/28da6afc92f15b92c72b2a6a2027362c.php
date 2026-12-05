<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'type' => 'neutral', // pilihan: success, warning, danger, info, neutral
    'pulse' => false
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
    'type' => 'neutral', // pilihan: success, warning, danger, info, neutral
    'pulse' => false
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php
    $styles = [
        'success' => 'bg-emerald-50 text-emerald-700 border-emerald-200 bg-dot-emerald-500',
        'warning' => 'bg-amber-50 text-amber-700 border-amber-200 bg-dot-amber-500',
        'danger'  => 'bg-rose-50 text-rose-700 border-rose-200 bg-dot-rose-500',
        'info'    => 'bg-blue-50 text-blue-700 border-blue-200 bg-dot-blue-500',
        'neutral' => 'bg-slate-100 text-slate-700 border-slate-200 bg-dot-slate-500',
    ][$type] ?? 'bg-slate-100 text-slate-700 border-slate-200';

    $dots = [
        'success' => 'bg-emerald-500',
        'warning' => 'bg-amber-500',
        'danger'  => 'bg-rose-500',
        'info'    => 'bg-blue-500',
        'neutral' => 'bg-slate-500',
    ][$type] ?? 'bg-slate-500';
?>

<span <?php echo e($attributes->merge(['class' => "inline-flex items-center gap-1.5 px-2.5 py-1 text-[11px] font-bold rounded-full border {$styles}"])); ?>>
    <span class="w-1.5 h-1.5 rounded-full <?php echo e($dots); ?> <?php echo e($pulse ? 'animate-pulse' : ''); ?>"></span>
    <span><?php echo e($slot); ?></span>
</span><?php /**PATH /home/abien/belajar/web/BengkelService_utuh/resources/views/components/badge.blade.php ENDPATH**/ ?>