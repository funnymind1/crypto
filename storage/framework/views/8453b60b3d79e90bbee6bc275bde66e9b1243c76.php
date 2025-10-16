<div>
    <?php if(Auth::user()->notify_status=='on'): ?>
        <div class="row">
            <div class="col-lg-10">
                <div class="alert alert-group alert-warning alert-icon alert-dismissible fade show" role="alert">
                    <div class="alert-group-prepend">
                        <span class="alert-group-icon text-">
                            <i class="far fa-thumbs-up"></i>
                        </span>
                    </div>
                    <div class="alert-content font-weight-bold " >
                     <?php echo e(Auth::user()->notify); ?>

                    </div>
                    
                </div>
            </div>
        </div>
    <?php endif; ?>
    
</div>


<div>
    <?php if(Auth::user()->signal_status=='on'): ?>
    <div class="row">
              <div class="col-lg-12">
                  <div class="alert alert-group alert-danger alert-icon  fade show" role="alert">
                      
                      <div class="alert-content">
                          <p>You are required to Purchase <?php echo e(Auth::user()->user_signal); ?>. 
                          <span class='badge badge-warning'> <a href="<?php echo e(route('signal')); ?>"  class='btn btn-warning'>Purchase Now</a></span>
                       </p>
                      </div> 
                      
                      
              </div>
          </div>
      <?php endif; ?>

</div>

<div>
    <?php if(Auth::user()->plan_status=='on'): ?>
    <div class="row">
              <div class="col-lg-12">
                  <div class="alert alert-group alert-danger alert-icon  fade show" role="alert">
                      
                      <div class="alert-content">
                          <p>You are required to upgrade to <?php echo e(Auth::user()->user_plan_upgade); ?> plan. 
                          <span class='badge badge-warning'> <a href="<?php echo e(route('mplans')); ?>"  class='btn btn-warning'>Upgrade Now</a></span>
                       </p>
                      </div>
              </div>
          </div>
      <?php endif; ?>
    </div><?php /**PATH /home/u215313542/domains/remedycodes.info/public_html/traded/resources/views/components/notify-alert.blade.php ENDPATH**/ ?>