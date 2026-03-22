@extends('welcome')

@section('title', 'Restau Darkom | Menu')

@section('content')

@include('components.hero')

<livewire:menu-section-app />

@include('components.features')

@include('components.about')
@endsection
