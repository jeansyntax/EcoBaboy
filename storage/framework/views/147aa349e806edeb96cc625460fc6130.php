<?php $__env->startSection('title', 'New bedding log'); ?>
<?php $__env->startSection('content'); ?>
<div class="top"><div><h1>New bedding log</h1></div></div>
<div class="card">
  <form method="POST" action="<?php echo e(route('bedding.store')); ?>" class="form">
    <?php echo csrf_field(); ?>
    <div><label>Pen</label>
      <select name="pen_id" required>
        <?php $__currentLoopData = $pens; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($p->id); ?>" <?php if((string) old('pen_id', $selected) === (string) $p->id): echo 'selected'; endif; ?>><?php echo e($p->name); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </select></div>
    <div><label>Date</label><input type="date" name="logged_at" value="<?php echo e(old('logged_at', now()->format('Y-m-d'))); ?>" required></div>
    <div><label>Bedding depth (cm)</label><input type="number" name="depth_cm" min="0" max="100" value="<?php echo e(old('depth_cm', 30)); ?>" required></div>
    <div><label>Moisture</label>
      <select name="moisture"><?php $__currentLoopData = ['dry', 'good', 'wet']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $m): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($m); ?>" <?php if(old('moisture', 'good') === $m): echo 'selected'; endif; ?>><?php echo e(ucfirst($m)); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
    <div><label>Bedding temperature (°C)</label><input type="number" step="0.1" name="temperature_c" value="<?php echo e(old('temperature_c')); ?>"></div>
    <div><label>Action taken</label>
      <select name="action"><?php $__currentLoopData = ['none' => 'None', 'turned' => 'Turned', 'added' => 'Added rice hull', 'replaced' => 'Replaced']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $v): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($k); ?>" <?php if(old('action', 'none') === $k): echo 'selected'; endif; ?>><?php echo e($v); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
    <div class="full"><label>Notes</label><textarea name="notes" rows="3"><?php echo e(old('notes')); ?></textarea></div>
    <div class="full"><button class="btn" type="submit">Save log</button> <a class="btn ghost" href="<?php echo e(route('bedding.index')); ?>">Cancel</a></div>
  </form>
  <?php if($pens->isEmpty()): ?><p class="muted">Create a pen first.</p><?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\babuyang\resources\views/bedding/create.blade.php ENDPATH**/ ?>