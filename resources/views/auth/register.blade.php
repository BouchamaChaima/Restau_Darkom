@extends('welcome')
@section('title', 'Register')
@section('content')
<div class="my-5">
    <h3 class="text-center">Register</h3>
    <form class="log_in row justify-content-center align-items-center mx-auto my-4" method="POST" action="{{ route('register') }}" style="height: 300px; border: 1px solid #dc0e0e; box-shadow: 0 0 5px #dc0e0e; border-radius: 10px;">
        @csrf
        <div class="form-group col-md-12">
            <input class="form-control" type="text" name="name" placeholder="Name" required>
        </div>
        <div class="form-group col-md-12">
            <input class="form-control" type="email" name="email" placeholder="Email" required>
        </div>
        <div class="form-group col-md-12">
            <input class="form-control" type="password" name="password" placeholder="Password => 6 characters" required>
        </div>
        <div class="form-group col-md-12">
            <button class="form-control" type="submit" style="background: #dc0e0e; color: #fff;">Register</button>
        </div>
        <div class="form-group col-md-12">
            <a href="{{route('login')}}" class="link">Do you have an account?Log in</a>
        </div>
    </form>
</div>
@endsection
