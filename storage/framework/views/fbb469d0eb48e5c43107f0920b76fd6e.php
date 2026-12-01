<?php $__env->startSection('title', 'Pens'); ?>
<?php $__env->startSection('content'); ?>
<div class="top">
  <div><h1>Pens</h1><p class="sub">Each pen is checked against the space its pigs need.</p></div>
  <a class="btn" href="<?php echo e(route('pens.create')); ?>">+ New pen</a>
</div>
<div class="card tw"><table>
  <tr><th>Pen</th><th>Size</th><th>Stage</th><th>Pigs / room for</th><th>Fit</th><th>Bedding</th><th></th></tr>
  <?php $__empty_1 = true; $__currentLoopData = $pens; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pen): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
    <tr>
      <td><a href="<?php echo e(route('pens.show', $pen)); ?>"><b><?php echo e($pen->name); ?></b></a></td>
      <td><?php echo e($pen->length_m + 0); ?> × <?php echo e($pen->width_m + 0); ?> m<br><span class="muted" style="font-size:12px"><?php echo e($pen->area); ?> m²</span></td>
      <td><?php echo e(ucfirst($pen->stage)); ?></td>
      <td><?php echo e($pen->pig_count); ?> / <?php echo e($pen->capacity); ?></td>
      <td><span class="badge b-<?php echo e($pen->fit_status); ?>"><?php echo e($pen->fit_status); ?></span></td>
      <td style="font-size:12px"><?php echo e($pen->beddingAlert() ?: 'OK'); ?></td>
      <td style="white-space:nowrap">
        <a class="btn sm ghost" href="<?php echo e(route('pens.show', $pen)); ?>">3D view</a>
        <a class="btn sm ghost" href="<?php echo e(route('pens.edit', $pen)); ?>">Edit</a>
        <form method="POST" action="<?php echo e(route('pens.destroy', $pen)); ?>" style="display:inline" onsubmit="return confirm('Delete this pen and its bedding logs?')"><?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?><button class="btn sm red">Delete</button></form>
      </td>
    </tr>
  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
    <tr><td colspan="7" class="muted">No pens yet.</td></tr>
  <?php endif; ?>
</table></div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\babuyang\resources\views/pens/index.blade.php ENDPATH**/ ?>