<div>
    <?php if($errors->any()): ?>
    <div class="row">
        <div class="col-lg-10">
            <div class="alert alert-danger alert-dismissable">
                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <li><?php echo e($error); ?></li>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            
            
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
    <span aria-hidden="true">&times;</span>
  </button>
            </div>
            
        </div>
    </div>
<?php endif; ?>
</div>


<?php /**PATH /home/u215313542/domains/remedycodes.info/public_html/traded/resources/views/components/error-alert.blade.php ENDPATH**/ ?>