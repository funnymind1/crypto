@extends('layouts.guest1')
@section('title', 'Forgot your password')
@section('content')
    
<body class="auth-body">
    <script src="temp/custom/js/regvalidation.js"></script>
    <div class="container text-center">
       
        
        <div class="auth-container rounded p-4 mt-4 mb-2">
             <div class="text-center mb-3">
            <a href="/">
                <img src="{{ asset('storage/app/public/'.$settings->logo)}}" style="height: 60px" class="text-center" />
            </a>
        </div>
            @error('email')
            <h5 class="fs-6 text-danger">{{ $message }}</h5>
        @enderror
            <h4 class="mb-5">Forgot Password</h4>
            <p>Please enter your email address. We will send you a link to change the password.</p>
                    
                    <form action="{{ route('password.email') }}" method="post">
                        @csrf
                        <div class="input-group mb-3">
                        <input id="email" type="email" placeholder="Email" name="email" class="form-control" placeholder="Search">
                        </div>
                        <button type="submit" class="btn btn-primary btn-block" type="submit">Submit</button>
                        <input type="hidden" name="subStep" value="1" />
                    </form>		<div class="mt-5">
                <p>Not a member? <a href="{{ route('register') }}">Sign up now</a></p>
                <p class="text-muted text-center">© Copyright {{$settings->site_name}}   All Rights Reserved.</p>
            </div>
        </div>
    </div>
    
    
@endsection
