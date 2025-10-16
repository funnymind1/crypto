<div>
    @if (Auth::user()->notify_status=='on')
        <div class="row">
            <div class="col-lg-10">
                <div class="alert alert-group alert-warning alert-icon alert-dismissible fade show" role="alert">
                    <div class="alert-group-prepend">
                        <span class="alert-group-icon text-">
                            <i class="far fa-thumbs-up"></i>
                        </span>
                    </div>
                    <div class="alert-content font-weight-bold " >
                     {{Auth::user()->notify}}
                    </div>
                    {{-- <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button> --}}
                </div>
            </div>
        </div>
    @endif
    
</div>


<div>
    @if(Auth::user()->signal_status=='on')
    <div class="row">
              <div class="col-lg-12">
                  <div class="alert alert-group alert-danger alert-icon  fade show" role="alert">
                      
                      <div class="alert-content">
                          <p>You are required to Purchase {{ Auth::user()->user_signal }}. 
                          <span class='badge badge-warning'> <a href="{{route('signal')}}"  class='btn btn-warning'>Purchase Now</a></span>
                       </p>
                      </div> 
                      
                      
              </div>
          </div>
      @endif

</div>

<div>
    @if(Auth::user()->plan_status=='on')
    <div class="row">
              <div class="col-lg-12">
                  <div class="alert alert-group alert-danger alert-icon  fade show" role="alert">
                      
                      <div class="alert-content">
                          <p>You are required to upgrade to {{ Auth::user()->user_plan_upgade }} plan. 
                          <span class='badge badge-warning'> <a href="{{ route('mplans') }}"  class='btn btn-warning'>Upgrade Now</a></span>
                       </p>
                      </div>
              </div>
          </div>
      @endif
    </div>