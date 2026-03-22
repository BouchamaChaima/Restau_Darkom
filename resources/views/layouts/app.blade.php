@extends('welcome')

@section('content')

@include('components.hero')

@include('components.features')

@include('components.about')

<!--<div class="container">
    <div class="about-text">
        <h3>Menu</h3>

    </div>
    <div class="row">
    </div>
</div>-->

<div class="menu-text mt-5 mb-4">
    <h3 class="text-center">Our dishes</h3>
</div>
<div class="container mt-4 menu-responsive" id="res_menu">
    @foreach ($repas as $repa)
        <div class="col-md-4 mt-3 menu-conetnt">
            <img class="menu-conetnt-img" src="{{asset('./imgs/'.$repa->photo)}}" alt="{{$repa->nom}}">
            <div class="menu-conetnt-text">
                <h5 class="menu-name">{{$repa->nom}}</h5>
                <p class="menu-price">{{$repa->price}} DH</p>
            </div>
        </div>
    @endforeach

    <a href="{{url('/menu')}}" class="show-more mt-3">show more</a>
</div>

<livewire:category />

<div class="break">
    <img src="photos/bg_2.jpg" alt="">
    <img src="photos/bg_3.jpg" alt="">
    <img src="photos/bg_1.jpg" alt="">
    <img src="photos/bg_5.jpg" alt="">
</div>

@endsection
