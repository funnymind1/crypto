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
<?php /**PATH /home/royaltradesoptio/public_html/resources/views/components/notify-alert.blade.php ENDPATH**/ ?>