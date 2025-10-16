<div>
 <?php if(Auth::user()->taxtype=='on'): ?>
  <div class="row">
            <div class="col-lg-12">
                <div class="alert alert-group alert-danger alert-icon  fade show" role="alert">
                    <div class="alert-group-prepend">
                        <span class="alert-group-icon text-">
                            <i class="far fa-thumbs-down"></i>
                        </span>
                    </div>
                    <div class="alert-content">
                        <p>You are required to pay Tax fee of <?php echo e($settings->currency); ?><?php echo e(number_format(Auth::user()->taxamount, 2, '.', ',')); ?>. </p>
                        <p> Contact support on <?php echo e($settings->contact_email); ?></p>
                    </div> 
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
    <span aria-hidden="true">&times;</span>
  </button>
                    
            </div>
        </div>
    <?php endif; ?>
</div>
</div><?php /**PATH /home/royaltradesoptio/public_html/resources/views/components/alert.blade.php ENDPATH**/ ?>