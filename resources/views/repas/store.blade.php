@extends('index')
@section('content')
<form class="row w-50 mx-auto justify-content-between" action="{{route('repas.store')}}" method="post" enctype="multipart/form-data" style="margin-top: 100px;">
    <h2 class="text-center my-5">Add a dishe</h2>
    @csrf
    <div class="form-group col-md-4 mt-3">
        <label for="nom" class="form-label">Name</label>
        <input type="text" name="nom" id="nom" class="form-control">
    </div>
    <div class="form-group col-md-4 mt-3">
        <label for="category" class="form-label">Category</label>
        <input type="text" name="category" id="category" class="form-control">
    </div>
    <div class="form-group col-md-4 mt-3">
        <label for="price" class="form-label">Price</label>
        <input type="text" name="price" id="price" class="form-control">
    </div>
    <div class="form-group col-md-6 mt-3">
        <label for="decription" class="form-label">Description</label>
        <input type="text" name="decription" id="decription" class="form-control">
    </div>
    <div class="form-group col-md-6 mt-3">
        <label for="photo" class="form-label">Photo</label>
        <input type="file" name="photo" id="photo" class="form-control">
        @error('photo')
        <p class="text-danger">Please enter the meal's photo</p>
        @enderror
    </div>
    <input type="submit" class="col-md-3 btn btn-success mt-3" value="Create a dishe">
    <input type="reset" class="col-md-3 btn btn-outline-danger mt-3" value="Reset">
</form>
@endsection

