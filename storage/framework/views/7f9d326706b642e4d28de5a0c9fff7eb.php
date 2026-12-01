<?php $__env->startSection('title', 'Health reports'); ?>
<?php $__env->startSection('content'); ?>
<div class="top">
  <div><h1>Health reports</h1><p class="sub">Report sick or dead pigs early. The municipal office sees urgent cases.</p></div>
  <a class="btn" href="<?php echo e(route('health.create')); ?>">+ Report</a>
</div>
<div class="card tw"><table>
  <tr><th>Date</th><th>Pen</th><th>Barangay</th><th>Signs</th><th>Affected</th><th>Dead</th><th>Severity</th><th>Status</th></tr>
  <?php $__empty_1 = true; $__currentLoopData = $reports; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
    <tr>
      <td><?php echo e($r->reported_on->format('M d, Y')); ?></td>
      <td><?php echo e($r->pen?->name ?? '-'); ?></td>
      <td><?php echo e($r->barangay); ?></td>
      <td style="font-size:12px"><?php echo e(collect($r->symptoms)->map(fn ($s) => \App\Models\HealthReport::SYMPTOMS[$s] ?? $s)->implode(', ') ?: '-'); ?></td>
      <td><?php echo e($r->pigs_affected); ?></td>
      <td><?php echo e($r->pigs_dead); ?></td>
      <td><span class="badge b-<?php echo e($r->severity); ?>"><?php echo e($r->severity); ?></span></td>
      <td><span class="badge b-<?php echo e($r->status); ?>"><?php echo e($r->status); ?></span></td>
    </tr>
  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
    <tr><td colspan="8" class="muted">No reports yet.</td></tr>
  <?php endif; ?>
</table></div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\babuyang\resources\views/health/index.blade.php ENDPATH**/ ?>