<div>
    @if ($errors->any())
    <div class="row">
        <div class="col-lg-10">
            <div class="alert alert-danger alert-dismissable">
                @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
            
            
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
    <span aria-hidden="true">&times;</span>
  </button>
            </div>
            
        </div>
    </div>
@endif
</div>


