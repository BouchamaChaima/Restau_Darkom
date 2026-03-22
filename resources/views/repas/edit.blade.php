@extends('index')
@section('content')
<form class="row w-50 mx-auto justify-content-between" action="{{route('repas.update', $repa->id)}}" enctype="multipart/form-data" method="post" style="margin-top: 100px;">
    <h2 class="text-center my-5">Edit a dishe</h2>
    @csrf
    @method('PUT')
    <div class="form-group col-md-4 mt-3">
        <label for="nom" class="form-label">Nom</label>
        <input type="text" value="{{$repa->nom}}" name="nom" id="nom" class="form-control">
    </div>
    <div class="form-group col-md-4 mt-3">
        <label for="category" class="form-label">Categorie</label>
        <input type="text" value="{{$repa->category}}" name="category" id="category" class="form-control">
    </div>
    <div class="form-group col-md-4 mt-3">
        <label for="price" class="form-label">Prix</label>
        <input type="text" value="{{$repa->price}}" name="price" id="price" class="form-control">
    </div>
    <div class="form-group col-md-6 mt-3">
        <label for="decription" class="form-label">Description</label>
        <input type="text" name="decription" id="decription" value="{{$repa->decription}}" class="form-control">
    </div>
    <div class="form-group col-md-6 mt-3">
        <label for="photo" class="form-label">Photo</label>
        <input type="file" name="photo" id="photo" class="form-control">
        @error('photo')
        <p class="text-danger">S'il vous plait entrer la photo de repas!</p>
        @enderror
    </div>
    <input type="submit" class="col-md-3 mt-3 btn btn-success" value="edit">
    <input type="reset" class="col-md-3 btn btn-outline-danger mt-3" value="Reset">
</form>

@endsection
