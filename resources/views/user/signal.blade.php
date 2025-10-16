@extends('layouts.dasht')
@section('title', $title)
@section('content')
<div class="udex-main" id="main" style="position: relative;">
	<div class="container">
	{{-- <script src="https://elitesglobal.net/js/validation.js"></script> --}}
	{{-- <h1>Welcome back eva,<br />Mon, 19 Feb 2024</h1><ul class="breadcrumb shadow-none p-0" style="background-color: transparent"> --}}
		<li class="breadcrumb-item"><a href="">Home</a></li>
		<li class="breadcrumb-item active">Dashboard</li>
	</ul>	
	<h3 class="font-weight-bold mb-3">Make Deposit</h3>
	<div class="row">
	


		@forelse($signals as $signal)
		<div class="col-12 col-md-3 py-2">
		
				<div class="card text-center">
					<div class="card-header"><h5 class="m-0">{{ $signal->name }}</h5></div>
					<div class="card-body p-0">
						<h5 class="font-weight-bold text-center my-3"> Signal Price: {{ Auth::user()->currency }} {{ $signal->price }}</h5>
						<ul class="list-group list-group-flush">
							
							
							<li class="list-group-item">
								Percentage: {{ $signal->increment_amount }}%
							</li>
							
					</div>
					
						<button type="button" class="btn btn-primary px-4 btn-sm" data-toggle="modal"
                                        data-target="#exampleModal{{ $signal->id }}">
                                        Subscribe Now
                                    </button>

					
				</div>
			
		</div>
		@empty
		<h2> No signals</h2>
			</div>
		@endforelse

		<script>
			$("#n_method").change(function(){
				$(".n_method").val($(this).val());
			});
		</script>
	</div>	\
   </div>

   @forelse($signals as $signal)



@empty
		<h2> No signals</h2>
			</div>
		@endforelse





    @foreach($signals as $signal)
                                    <div class="modal fade" id="exampleModal{{ $signal->id }}" tabindex="-1"
                                        aria-labelledby="exampleModalLabel" aria-hidden="true">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="exampleModalLabel">Subscribe</h5>
                                                    <button type="button" class="close" data-dismiss="modal"
                                                        aria-label="Close">
                                                        <span aria-hidden="true">&times;</span>
                                                    </button>
                                                </div>
                                                <div class="modal-body">
                                                    <div>
                                                       
                                                            <div class="row">
                                                               
                                                            </div>
                                                      
                                                            <form  method="POST" action="{{route('newdeposit')}}" >
																@csrf
                                                                <div class="form-group mb-2 text-left">
                                                                    <label for="">  </label>
                                                                    <select name="payment_method" required  class="form-control" >
                                                                        <option value="Choose" selected disabled>Choose Payment Method</option>
                                                                        @forelse( $dmethods as $method)
                                                                        <option value="{{ $method->name }}">{{ $method->name }}</option>
                                                                        @empty
                                                                        <option class="">No Payment Method enabled at the moment, please check
                                                                            back later.</option>
                                                                        @endforelse
                                                                       
                                                                    </select>
                                                                </div>
																<input type="hidden" name='asset' value="{{ $signal->name }}" class="form-control" readonly >
                                                                <div class="form-group mb-2 text-left">
                                                                    <label for="">Amount ({{ Auth::user()->currency }})</label>
                                                                    <input type="number" name='amount' value="{{ $signal->price }}" class="form-control" readonly >
                                                                    {{-- <small>Amount will be deducted from your account balance.</small> --}}
                                                                </div>
                                                                <div class="form-group mb-2 text-left">
                                                                    <button class="btn btn-primary">Subscribe</button>
                                                                </div>
                                                            </form>
                                                       
                                                    
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
         
			
								</div>

							</div>
							@endforeach
							</div>

@endsection