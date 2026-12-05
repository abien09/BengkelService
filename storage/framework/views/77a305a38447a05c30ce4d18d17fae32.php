<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'title' => 'Metrik',
    'value' => '0',
    'subtitle' => '',
    'icon' => 'spark',
    'color' => 'red' // red, amber, blue, emerald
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
    'title' => 'Metrik',
    'value' => '0',
    'subtitle' => '',
    'icon' => 'spark',
    'color' => 'red' // red, amber, blue, emerald
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php
    $bgIcon = [
        'red'     => 'bg-red-50 text-red-600',
        'amber'   => 'bg-amber-50 text-amber-600',
        'blue'    => 'bg-blue-50 text-blue-600',
        'emerald' => 'bg-emerald-50 text-emerald-600',
    ][$color] ?? 'bg-slate-100 text-slate-700';
?>

<div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-xs flex items-center justify-between group hover:border-red-500 transition">
    <div>
        <span class="text-[11px] font-bold font-mono text-slate-400 uppercase tracking-wider block"><?php echo e($title); ?></span>
        <strong class="text-3xl font-black text-slate-900 mt-1 block">
            <?php echo e($value); ?>

        </strong>
        <?php if($subtitle): ?>
            <span class="text-[11px] font-medium mt-1 inline-block text-slate-500"><?php echo e($subtitle); ?></span>
        <?php endif; ?>
    </div>
    <div class="w-12 h-12 <?php echo e($bgIcon); ?> rounded-xl flex items-center justify-center group-hover:scale-110 transition">
        <?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => $icon,'class' => 'h-6 w-6']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($icon),'class' => 'h-6 w-6']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
    </div>
</div><?php /**PATH /home/abien/belajar/web/BengkelService_utuh/resources/views/components/stat-card.blade.php ENDPATH**/ ?>