<?php $__env->startSection('title', $pen->name); ?>
<?php $__env->startSection('content'); ?>
<div class="top">
  <div><h1><?php echo e($pen->name); ?> <span class="badge b-<?php echo e($pen->fit_status); ?>" style="vertical-align:middle"><?php echo e($pen->fit_status); ?></span></h1>
    <p class="sub"><?php echo e($pen->length_m + 0); ?> × <?php echo e($pen->width_m + 0); ?> m, <?php echo e(ucfirst($pen->stage)); ?>, <?php echo e($pen->space_per_pig + 0); ?> m² per pig</p></div>
  <div>
    <a class="btn ghost" href="<?php echo e(route('bedding.create', ['pen' => $pen->id])); ?>">Log bedding</a>
    <a class="btn ghost" href="<?php echo e(route('pens.edit', $pen)); ?>">Edit pen</a>
  </div>
</div>

<?php if($alert): ?><div class="alert"><?php echo e($alert); ?></div><?php endif; ?>

<div class="card">
  <div class="bar">
    <button class="btn" id="btnAdd" type="button">+ Add pig</button>
    <button class="btn ghost" id="btnAdd5" type="button">+5</button>
    <button class="btn ghost" id="btnRem" type="button">− Remove</button>
    <button class="btn ghost" id="btnReset" type="button">Reset to actual (<?php echo e($pen->pig_count); ?>)</button>
    <button class="btn ghost" id="btnPause" type="button">Pause</button>
  </div>
  <?php echo $__env->make('partials.sim', ['l' => $pen->length_m + 0, 'w' => $pen->width_m + 0, 'stage' => $pen->stage, 'space' => $pen->space_per_pig + 0, 'count' => $pen->pig_count, 'standards' => $standards], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
  <p class="muted" style="font-size:12px;margin:10px 0 0">Add or remove pigs to test "what if" without changing your records. Space values are starting defaults, confirm them with your vet or the BAI.</p>
</div>

<div class="grid g2">
  <div class="card">
    <h2>Pig batches in this pen</h2>
    <?php $__empty_1 = true; $__currentLoopData = $pen->batches->where('status', 'active'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $b): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
      <div style="padding:6px 0;border-bottom:1px solid #eee9dc"><b><?php echo e($b->batch_name); ?></b>: <?php echo e($b->head_count); ?> pigs<?php echo e($b->avg_weight_kg ? ', avg ' . ($b->avg_weight_kg + 0) . ' kg' : ''); ?></div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
      <p class="muted">No pigs assigned. <a href="<?php echo e(route('pigs.create')); ?>">Add a batch</a>.</p>
    <?php endif; ?>
  </div>
  <div class="card">
    <h2>Recent bedding logs</h2>
    <?php $__empty_1 = true; $__currentLoopData = $logs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
      <div style="padding:6px 0;border-bottom:1px solid #eee9dc"><?php echo e($l->logged_at->format('M d')); ?>: <?php echo e($l->depth_cm); ?> cm, <?php echo e($l->moisture); ?>, <?php echo e($l->action); ?></div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
      <p class="muted">No bedding logs yet.</p>
    <?php endif; ?>
  </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\babuyang\resources\views/pens/show.blade.php ENDPATH**/ ?>