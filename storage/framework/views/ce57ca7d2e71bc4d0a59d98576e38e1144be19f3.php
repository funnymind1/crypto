

<?php $__env->startSection('title', 'Contact us'); ?>

<?php $__env->startSection('styles'); ?>
<?php echo \Illuminate\View\Factory::parentPlaceholder('styles'); ?>

<?php $__env->stopSection(); ?>
<?php $content = app('App\Http\Controllers\FrontController'); ?>
<?php $__env->startSection('content'); ?>

   
<section class="hero-section">
    <div class="container">
        <h1>Contact Us</h1>
    </div>
    <style>
        body {background-color: #f5faff;}
    </style>
    </section>
        <div class="container">
            <div class="row text-center my-5">
                                <div class="col-md py-3">
                        <span class="p-3 d-inline-block rounded shadow-sm text-primary bg-white">
                            <i class="fas fa-phone fa-2x"></i>
                        </span>
                        <h5 class="my-3">Phone Number</h5>
                        <p class="text-muted">tel:<?php echo e($settings->whatsapp); ?></p>
                    </div>
                            <div class="col-md py-3">
                    <span class="p-3 d-inline-block rounded shadow-sm text-primary bg-white">
                        <i class="fas fa-envelope fa-2x"></i>
                    </span>
                    <h5 class="my-3">Email</h5>
                    <p class="text-muted"><a href="mailto://<?php echo e($settings->contact_email); ?>"><?php echo e($settings->contact_email); ?></a></p>
                </div>
                                <div class="col-md py-3">
                        <span class="p-3 d-inline-block rounded shadow-sm text-primary bg-white">
                            <i class="fas fa-map-marker-alt fa-2x"></i>
                        </span>
                        <h5 class="my-3">Address</h5>
                        <p class="text-muted"><?php echo e($settings->site_name); ?> Company reg 22747 IBC 2015 with registered address Suite 305, Griffith Corporate Centre, P.O. Box 1510, Beachmont Kingstown, St. Vincent and the Grenadines.<?php echo e($settings->site_name); ?> SA (PTY) Ltd Company reg. No.2015/341406/07 with registered address Katherine & West Suite 18 Second floor 114 West Street Sandton, Johannesburg 2031. <?php echo e($settings->site_name); ?> (Seychelles) Ltd, Company reg. Co. No.8419176-1 with registered address Room S203A, Second Floor, Orion Complex, Victoria, Mahe, Republic of Seychelles. <?php echo e($settings->site_name); ?> Fintech Services Ltd, Company reg. ?? 3482</p>
                    </div>
                        </div>
            <div class="shadow-sm bg-white p-3 p-md-5 rounded-lg">
                <h3 class="font-weight-bold mb-5">Get in Touch!</h3>
            <div class="alerter">  <?php if (isset($component)) { $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4 = $component; } ?>
<?php $component = $__env->getContainer()->make(Illuminate\View\AnonymousComponent::class, ['view' => 'components.danger-alert','data' => []]); ?>
<?php $component->withName('danger-alert'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4)): ?>
<?php $component = $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4; ?>
<?php unset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4); ?>
<?php endif; ?>
          <?php if (isset($component)) { $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4 = $component; } ?>
<?php $component = $__env->getContainer()->make(Illuminate\View\AnonymousComponent::class, ['view' => 'components.success-alert','data' => []]); ?>
<?php $component->withName('success-alert'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4)): ?>
<?php $component = $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4; ?>
<?php unset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4); ?>
<?php endif; ?></div> 
            <!-- <script type="text/javascript" src="temp/custom/js/mail.js"></script> -->
            <form method="POST" action="<?php echo e(route('enquiry')); ?>" id="contactform">
          <?php echo csrf_field(); ?>
                        <select name="subject" class="custom-select mb-3 wow slideInLeft">
                            <option value="Finance Question">Finance Question</option>
                            <option value="Technical Question">Technical Question</option>
                        </select>
                    
      <div class="input-group mb-3 wow slideInLeft">
                    <input type="text" name="name" placeholder="Name" required class="form-control" value="">
                
                    <input type="text" name="email" placeholder="Email" required class="form-control" value="">
                    </div>				 <div class="form-group">
                        <textarea name="message" placeholder="Message" class="form-control wow slideInLeft" rows="5"></textarea>
                    </div> 
                    <div class="col-12" style="padding:5px 0">
                        <button name="Submit" type="submit" id="sendform" class="btn btn-primary wow slideInLeft">Send</button>
                    </div>
            </form>
            </div>
    
    </div>
    

    
<?php $__env->stopSection(); ?>

<?php $__env->startSection('scripts'); ?>
<?php echo \Illuminate\View\Factory::parentPlaceholder('scripts'); ?>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.base', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/u215313542/domains/remedycodes.info/public_html/traded/resources/views/home/contact.blade.php ENDPATH**/ ?>