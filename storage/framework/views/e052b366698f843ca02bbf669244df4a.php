<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?php echo $__env->yieldContent('title', 'BWA Farm'); ?> | Babuyang Walang Amoy</title>
<link rel="stylesheet" href="<?php echo e(asset('css/app.css')); ?>">
</head>
<body>
<?php if(auth()->guard()->check()): ?>
<div class="shell">
  <aside class="side">
    <div class="brand">🐖 BWA Farm</div>
    <a href="<?php echo e(route('dashboard')); ?>" class="<?php echo e(request()->routeIs('dashboard') ? 'on' : ''); ?>">Dashboard</a>
    <a href="<?php echo e(route('pens.index')); ?>" class="<?php echo e(request()->routeIs('pens.*') ? 'on' : ''); ?>">Pens</a>
    <a href="<?php echo e(route('pigs.index')); ?>" class="<?php echo e(request()->routeIs('pigs.*') ? 'on' : ''); ?>">Pig batches</a>
    <a href="<?php echo e(route('bedding.index')); ?>" class="<?php echo e(request()->routeIs('bedding.*') ? 'on' : ''); ?>">Bedding log</a>
    <a href="<?php echo e(route('health.index')); ?>" class="<?php echo e(request()->routeIs('health.*') ? 'on' : ''); ?>">Health reports</a>
    <a href="<?php echo e(route('simulator')); ?>" class="<?php echo e(request()->routeIs('simulator') ? 'on' : ''); ?>">3D simulator</a>
    <?php if(auth()->user()->isAdmin()): ?>
      <div class="sec">Admin</div>
      <a href="<?php echo e(route('admin.index')); ?>" class="<?php echo e(request()->routeIs('admin.index') ? 'on' : ''); ?>">Overview</a>
      <a href="<?php echo e(route('admin.reports')); ?>" class="<?php echo e(request()->routeIs('admin.reports') ? 'on' : ''); ?>">All reports</a>
      <a href="<?php echo e(route('admin.standards')); ?>" class="<?php echo e(request()->routeIs('admin.standards') ? 'on' : ''); ?>">Space standards</a>
    <?php endif; ?>
    <div class="who"><?php echo e(auth()->user()->name); ?><br><?php echo e(auth()->user()->farm_name ?: auth()->user()->barangay); ?></div>
    <form method="POST" action="<?php echo e(route('logout')); ?>"><?php echo csrf_field(); ?><button type="submit">Log out</button></form>
  </aside>
  <main class="main">
    <?php if(session('ok')): ?><div class="flash ok"><?php echo e(session('ok')); ?></div><?php endif; ?>
    <?php if(session('warn')): ?><div class="flash warn"><?php echo e(session('warn')); ?></div><?php endif; ?>
    <?php if($errors->any()): ?>
      <div class="flash err"><?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><div><?php echo e($e); ?></div><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></div>
    <?php endif; ?>
    <?php echo $__env->yieldContent('content'); ?>
  </main>
</div>
<?php else: ?>
  <?php echo $__env->yieldContent('content'); ?>
<?php endif; ?>
<?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\babuyang\resources\views/layouts/app.blade.php ENDPATH**/ ?>