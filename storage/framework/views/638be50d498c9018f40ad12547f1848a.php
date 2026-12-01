<?php $__env->startSection('title', '3D simulator'); ?>
<?php $__env->startSection('content'); ?>
<div class="top"><div><h1>3D pen simulator</h1><p class="sub">Try any pen size before you build. Add pigs and watch how they move.</p></div></div>
<div class="card">
  <div class="bar">
    <div><label>Length (m)</label><input id="inL" type="number" min="1" max="50" step="0.1" value="4"></div>
    <div><label>Width (m)</label><input id="inW" type="number" min="1" max="50" step="0.1" value="3"></div>
    <div style="min-width:190px"><label>Pig stage</label>
      <select id="inStage"><?php $__currentLoopData = $standards; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($k); ?>" <?php if($k === 'grower'): echo 'selected'; endif; ?>><?php echo e($s['label']); ?> (<?php echo e($s['range']); ?>)</option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
    <div><label>Space per pig (m²)</label><input id="inSpace" type="number" min="0.1" max="10" step="0.05" value="<?php echo e($standards['grower']['space'] ?? 0.8); ?>"></div>
    <button class="btn" id="btnAdd" type="button">+ Add pig</button>
    <button class="btn ghost" id="btnAdd5" type="button">+5</button>
    <button class="btn ghost" id="btnRem" type="button">− Remove</button>
    <button class="btn ghost" id="btnReset" type="button">Clear</button>
    <button class="btn ghost" id="btnPause" type="button">Pause</button>
  </div>
  <?php echo $__env->make('partials.sim', ['l' => 4, 'w' => 3, 'stage' => 'grower', 'space' => $standards['grower']['space'] ?? 0.8, 'count' => 4, 'reset' => 0, 'standards' => $standards], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\babuyang\resources\views/simulator.blade.php ENDPATH**/ ?>