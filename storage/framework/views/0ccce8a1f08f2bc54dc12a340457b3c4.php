<?php $__env->startSection('title', 'Bedding log'); ?>
<?php $__env->startSection('content'); ?>
<div class="top">
  <div><h1>Bedding log</h1><p class="sub">Deep bedding only works when it stays dry and gets turned. Log it here.</p></div>
  <a class="btn" href="<?php echo e(route('bedding.create')); ?>">+ New log</a>
</div>
<form method="GET" class="bar">
  <div style="min-width:200px"><label>Filter by pen</label>
    <select name="pen" onchange="this.form.submit()"><option value="">All pens</option>
      <?php $__currentLoopData = $pens; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($p->id); ?>" <?php if(request('pen') == $p->id): echo 'selected'; endif; ?>><?php echo e($p->name); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </select></div>
</form>
<div class="card tw"><table>
  <tr><th>Date</th><th>Pen</th><th>Depth</th><th>Moisture</th><th>Temp</th><th>Action</th><th>Notes</th><th></th></tr>
  <?php $__empty_1 = true; $__currentLoopData = $logs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
    <tr>
      <td><?php echo e($l->logged_at->format('M d, Y')); ?></td>
      <td><?php echo e($l->pen?->name); ?></td>
      <td><?php echo e($l->depth_cm); ?> cm</td>
      <td><span class="badge <?php echo e($l->moisture === 'wet' ? 'b-overcrowded' : 'b-comfortable'); ?>"><?php echo e($l->moisture); ?></span></td>
      <td><?php echo e($l->temperature_c ? $l->temperature_c . ' °C' : '-'); ?></td>
      <td><?php echo e(ucfirst($l->action)); ?></td>
      <td><?php echo e($l->notes); ?></td>
      <td><form method="POST" action="<?php echo e(route('bedding.destroy', $l)); ?>" onsubmit="return confirm('Delete this log?')"><?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?><button class="btn sm red">Delete</button></form></td>
    </tr>
  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
    <tr><td colspan="8" class="muted">No bedding logs yet.</td></tr>
  <?php endif; ?>
</table></div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\babuyang\resources\views/bedding/index.blade.php ENDPATH**/ ?>