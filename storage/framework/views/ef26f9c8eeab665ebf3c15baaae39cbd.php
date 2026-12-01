<?php $__env->startSection('title', 'Pig batches'); ?>
<?php $__env->startSection('content'); ?>
<div class="top">
  <div><h1>Pig batches</h1><p class="sub">Groups of pigs raised together. Active batches count toward pen capacity.</p></div>
  <a class="btn" href="<?php echo e(route('pigs.create')); ?>">+ New batch</a>
</div>
<div class="card tw"><table>
  <tr><th>Batch</th><th>Pen</th><th>Stage</th><th>Pigs</th><th>Avg kg</th><th>Date in</th><th>Status</th><th></th></tr>
  <?php $__empty_1 = true; $__currentLoopData = $batches; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $b): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
    <tr>
      <td><b><?php echo e($b->batch_name); ?></b></td>
      <td><?php echo e($b->pen?->name ?? '-'); ?></td>
      <td><?php echo e(ucfirst($b->stage)); ?></td>
      <td><?php echo e($b->head_count); ?></td>
      <td><?php echo e($b->avg_weight_kg ? $b->avg_weight_kg + 0 : '-'); ?></td>
      <td><?php echo e($b->date_in->format('M d, Y')); ?></td>
      <td><span class="badge b-<?php echo e($b->status); ?>"><?php echo e($b->status); ?></span></td>
      <td style="white-space:nowrap">
        <a class="btn sm ghost" href="<?php echo e(route('pigs.edit', $b)); ?>">Edit</a>
        <form method="POST" action="<?php echo e(route('pigs.destroy', $b)); ?>" style="display:inline" onsubmit="return confirm('Delete this batch?')"><?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?><button class="btn sm red">Delete</button></form>
      </td>
    </tr>
  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
    <tr><td colspan="8" class="muted">No batches yet.</td></tr>
  <?php endif; ?>
</table></div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\babuyang\resources\views/pigs/index.blade.php ENDPATH**/ ?>