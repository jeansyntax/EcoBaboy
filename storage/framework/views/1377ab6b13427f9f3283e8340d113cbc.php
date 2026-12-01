<?php $__env->startSection('title', 'Log in'); ?>
<?php $__env->startSection('content'); ?>
<div class="auth">
  <div class="brand">🐖 BWA Farm</div>
  <p class="sub" style="text-align:center;margin-bottom:16px">Babuyang Walang Amoy farm manager</p>
  <div class="card">
    <h2>Log in</h2>
    <?php if($errors->any()): ?><div class="flash err"><?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><div><?php echo e($e); ?></div><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></div><?php endif; ?>
    <form method="POST" action="<?php echo e(route('login')); ?>" class="form" style="grid-template-columns:1fr">
      <?php echo csrf_field(); ?>
      <div><label>Email</label><input type="email" name="email" value="<?php echo e(old('email')); ?>" required autofocus></div>
      <div><label>Password</label><input type="password" name="password" required></div>
      <label class="chk"><input type="checkbox" name="remember" value="1"> Remember me</label>
      <button class="btn" type="submit">Log in</button>
    </form>
    <p class="muted" style="margin:14px 0 0">No account? <a href="<?php echo e(route('register')); ?>">Register as a farmer</a></p>
  </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\babuyang\resources\views/auth/login.blade.php ENDPATH**/ ?>