<?php $__env->startSection('title', 'Forgot your password'); ?>
<?php $__env->startSection('content'); ?>
    
<body class="auth-body">
    <script src="temp/custom/js/regvalidation.js"></script>
    <div class="container text-center">
       
        
        <div class="auth-container rounded p-4 mt-4 mb-2">
             <div class="text-center mb-3">
            <a href="/">
                <img src="<?php echo e(asset('storage/app/public/'.$settings->logo)); ?>" style="height: 60px" class="text-center" />
            </a>
        </div>
            <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
            <h5 class="fs-6 text-danger"><?php echo e($message); ?></h5>
        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            <h4 class="mb-5">Forgot Password</h4>
            <p>Please enter your email address. We will send you a link to change the password.</p>
                    
                    <form action="<?php echo e(route('password.email')); ?>" method="post">
                        <?php echo csrf_field(); ?>
                        <div class="input-group mb-3">
                        <input id="email" type="email" placeholder="Email" name="email" class="form-control" placeholder="Search">
                        </div>
                        <button type="submit" class="btn btn-primary btn-block" type="submit">Submit</button>
                        <input type="hidden" name="subStep" value="1" />
                    </form>		<div class="mt-5">
                <p>Not a member? <a href="<?php echo e(route('register')); ?>">Sign up now</a></p>
                <p class="text-muted text-center">© Copyright <?php echo e($settings->site_name); ?>   All Rights Reserved.</p>
            </div>
        </div>
    </div>
    
    
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.guest1', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/u215313542/domains/remedycodes.info/public_html/traded/resources/views/auth/forgot-password.blade.php ENDPATH**/ ?>