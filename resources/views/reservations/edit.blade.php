@extends('index')
@section('content')
<form class="row w-50 my-5 mx-auto justify-content-between" action="{{ route('reservations.update', $reservation->id) }}" method="POST">
    <strong class="text-center my-2">User id: {{$reservation->user->name}} & Table Number: {{$reservation->table->num_table}}</strong>
    @csrf
    <div class="col-md-6 mt-3 form-group">
        <input class="form-control custom-input" value="{{$reservation->user->name}}" type="text" name="name" placeholder="Your name">
    </div>
    <div class="col-md-6 mt-3 form-group">
        <input class="form-control custom-input" value="{{$reservation->user->email}}" type="email" name="email" placeholder="Email">
    </div>
    <div class="col-md-6 mt-3 form-group">
        <input class="form-control custom-input" value="{{$reservation->user->phone}}" type="text" name="phone" placeholder="Phone">
    </div>
    <div class="col-md-6 mt-3 form-group">
        <input class="form-control custom-input" type="text" name="guests" placeholder="Number of guests">
    </div>
    <div class="col-md-6 mt-3 form-group">
        <input class="form-control custom-input" value="{{$reservation->date_reservation}}" type="date" name="date">
    </div>
    <div class="col-md-6 mt-3 form-group">
        <input class="form-control custom-input" type="text" name="time" placeholder="Time">
    </div>
    <div class="form-group col-md-12 mt-3 green-border-focus">
        <textarea class="form-control custom-input" id="exampleFormControlTextarea5" rows="3" name="message" placeholder="Message"></textarea>
    </div>
    <div class="col-md-4 mt-3">
        <input class="form-control btn btn-danger" type="submit" value="Edit">
    </div>
    <div class="col-md-4 mt-3">
        <input class="form-control btn btn-success" type="reset" value="Reset">
    </div>
    @if ($errors->any())
        <div class="alert alert-danger mt-4">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
</form>
@endsection
