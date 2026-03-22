@extends('welcome')
@section('title', 'Login')
@section('content')
<!-- Login Form -->
<div class="my-5">
    @if ($errors->has('email'))
        <div class="alert alert-danger">
            {{ $errors->first('email') }}
        </div>
    @endif
    <h3 class="text-center">Log in</h3>
    <form class="log_in row justify-content-center align-items-center mx-auto my-4" method="POST" action="{{ route('login') }}" style="height: 300px; border: 1px solid #dc0e0e; box-shadow: 0 0 5px #dc0e0e; border-radius: 10px;">
        @csrf
        <div class="form-group col-md-12">
            <input class="form-control" type="email" name="email" placeholder="Email" required>
        </div>
        <div class="form-group col-md-12">
            <input class="form-control" type="password" name="password" placeholder="Password" required>
        </div>
        <div class="form-group col-md-12">
            <button class="form-control col-md-12" type="submit" style="background: #dc0e0e; color: #fff;">Login</button>
        </div>
        <div class="col-md-12">
            <a href="{{route('register')}}" class="link">Don't you have an account?Register</a>
        </div>
    </form>
</div>
@endsection
