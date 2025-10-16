@extends('layouts.base')

@section('title', 'Contact us')

@section('styles')
@parent

@endsection
@inject('content', 'App\Http\Controllers\FrontController')
@section('content')

   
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
                        <p class="text-muted">tel:{{ $settings->whatsapp }}</p>
                    </div>
                            <div class="col-md py-3">
                    <span class="p-3 d-inline-block rounded shadow-sm text-primary bg-white">
                        <i class="fas fa-envelope fa-2x"></i>
                    </span>
                    <h5 class="my-3">Email</h5>
                    <p class="text-muted"><a href="mailto://{{ $settings->contact_email }}">{{ $settings->contact_email }}</a></p>
                </div>
                                <div class="col-md py-3">
                        <span class="p-3 d-inline-block rounded shadow-sm text-primary bg-white">
                            <i class="fas fa-map-marker-alt fa-2x"></i>
                        </span>
                        <h5 class="my-3">Address</h5>
                        <p class="text-muted">{{ $settings->site_name }} Company reg 22747 IBC 2015 with registered address Suite 305, Griffith Corporate Centre, P.O. Box 1510, Beachmont Kingstown, St. Vincent and the Grenadines.{{ $settings->site_name }} SA (PTY) Ltd Company reg. No.2015/341406/07 with registered address Katherine & West Suite 18 Second floor 114 West Street Sandton, Johannesburg 2031. {{ $settings->site_name }} (Seychelles) Ltd, Company reg. Co. No.8419176-1 with registered address Room S203A, Second Floor, Orion Complex, Victoria, Mahe, Republic of Seychelles. {{ $settings->site_name }} Fintech Services Ltd, Company reg. ?? 3482</p>
                    </div>
                        </div>
            <div class="shadow-sm bg-white p-3 p-md-5 rounded-lg">
                <h3 class="font-weight-bold mb-5">Get in Touch!</h3>
            <div class="alerter">  <x-danger-alert/>
          <x-success-alert/></div> 
            <!-- <script type="text/javascript" src="temp/custom/js/mail.js"></script> -->
            <form method="POST" action="{{route('enquiry')}}" id="contactform">
          @csrf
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
    

    
@endsection

@section('scripts')
@parent

@endsection