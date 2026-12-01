<div id="simroot" data-l="<?php echo e($l); ?>" data-w="<?php echo e($w); ?>" data-stage="<?php echo e($stage); ?>" data-space="<?php echo e($space); ?>" data-count="<?php echo e($count); ?>" data-reset="<?php echo e($reset ?? $count); ?>" data-standards="<?php echo e(json_encode($standards)); ?>">
  <div class="simview" id="simview"></div>
  <div class="simstats">
    <div><b id="sArea">-</b><span>Pen floor area</span></div>
    <div><b id="sCount">-</b><span>Pigs in pen</span></div>
    <div><b id="sPer">-</b><span>Space per pig</span></div>
    <div><b id="sCap">-</b><span>Max recommended</span></div>
    <div><b><span id="sStatus" class="badge">-</span></b><span>Fit status</span></div>
    <div><b id="sMove" style="font-size:14px">-</b><span>How they move</span></div>
  </div>
</div>
<?php $__env->startPush('scripts'); ?>
<script src="<?php echo e(asset('vendor/three.min.js')); ?>"></script>
<script src="<?php echo e(asset('js/pen-sim.js')); ?>"></script>
<script src="<?php echo e(asset('js/sim-ui.js')); ?>"></script>
<?php $__env->stopPush(); ?>
<?php /**PATH C:\xampp\htdocs\babuyang\resources\views/partials/sim.blade.php ENDPATH**/ ?>