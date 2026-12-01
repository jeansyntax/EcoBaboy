<?php $__env->startSection('title', 'Dashboard'); ?>
<?php $__env->startSection('content'); ?>
<div class="top">
  <div><h1>Dashboard</h1><p class="sub"><?php echo e(auth()->user()->farm_name ?: 'Your farm'); ?> overview</p></div>
  <div><a class="btn" href="<?php echo e(route('pens.create')); ?>">+ New pen</a></div>
</div>

<div class="grid g4" style="margin-bottom:16px">
  <div class="card stat" style="margin:0"><b><?php echo e($stats['pens']); ?></b><span>Pens</span></div>
  <div class="card stat" style="margin:0"><b><?php echo e($stats['pigs']); ?></b><span>Active pigs</span></div>
  <div class="card stat" style="margin:0"><b style="color:<?php echo e($stats['overcrowded'] ? 'var(--bad)' : 'inherit'); ?>"><?php echo e($stats['overcrowded']); ?></b><span>Overcrowded pens</span></div>
  <div class="card stat" style="margin:0"><b><?php echo e($stats['open_reports']); ?></b><span>Open health reports</span></div>
</div>

<div class="grid g2">
  <div class="card">
    <h2>Needs attention</h2>
    <?php $__empty_1 = true; $__currentLoopData = $alerts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $a): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
      <div class="alert <?php echo e(str_contains($a['text'], 'Overcrowded') ? 'bad' : ''); ?>">
        <div><b><?php echo e($a['pen']->name); ?></b>: <?php echo e($a['text']); ?></div>
        <a style="margin-left:auto" href="<?php echo e(route('pens.show', $a['pen'])); ?>">Open</a>
      </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
      <p class="muted">All pens look fine right now.</p>
    <?php endif; ?>
  </div>

  <div class="card">
    <h2>Your pens</h2>
    <?php $__empty_1 = true; $__currentLoopData = $pens; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pen): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
      <div style="display:flex;justify-content:space-between;align-items:center;padding:8px 0;border-bottom:1px solid #eee9dc">
        <div><a href="<?php echo e(route('pens.show', $pen)); ?>"><b><?php echo e($pen->name); ?></b></a><br>
          <span class="muted" style="font-size:12px"><?php echo e($pen->pig_count); ?> pigs, room for <?php echo e($pen->capacity); ?></span></div>
        <span class="badge b-<?php echo e($pen->fit_status); ?>"><?php echo e($pen->fit_status); ?></span>
      </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
      <p class="muted">No pens yet. <a href="<?php echo e(route('pens.create')); ?>">Add your first pen</a>.</p>
    <?php endif; ?>
  </div>
</div>

<div class="card">
  <div style="display:flex;justify-content:space-between"><h2>Recent health reports</h2><a href="<?php echo e(route('health.create')); ?>">+ Report</a></div>
  <div class="tw"><table>
    <tr><th>Date</th><th>Barangay</th><th>Affected</th><th>Severity</th><th>Status</th></tr>
    <?php $__empty_1 = true; $__currentLoopData = $reports; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
      <tr><td><?php echo e($r->reported_on->format('M d, Y')); ?></td><td><?php echo e($r->barangay); ?></td><td><?php echo e($r->pigs_affected); ?></td>
        <td><span class="badge b-<?php echo e($r->severity); ?>"><?php echo e($r->severity); ?></span></td><td><span class="badge b-<?php echo e($r->status); ?>"><?php echo e($r->status); ?></span></td></tr>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
      <tr><td colspan="5" class="muted">No reports yet.</td></tr>
    <?php endif; ?>
  </table></div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\babuyang\resources\views/dashboard.blade.php ENDPATH**/ ?>