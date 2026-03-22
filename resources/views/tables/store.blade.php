@extends('index')
@section('content')
<form class="row w-50 mx-auto justify-content-between" action="{{route('tables.store')}}" method="post" enctype="multipart/form-data" style="margin-top: 100px;">
    <h2 class="text-center my-5">Add a table</h2>
    @csrf
    <div class="form-group col-md-4 mt-3">
        <label for="num_table" class="form-label">Table number</label>
        <input type="text" name="num_table" id="num_table" class="form-control">
        @error('num_table')
        <p class="text-danger">{{$message}}</p>
        @enderror
    </div>
    <div class="form-group col-md-4 mt-3">
        <label for="seating_capacity" class="form-label">Seating capacity</label>
        <input type="text" name="seating_capacity" id="seating_capacity" class="form-control">
    </div>
    <div class="form-group col-md-4 mt-3">
        <label for="prix" class="form-label">Price</label>
        <input type="text" name="prix" id="prix" class="form-control">
    </div>
    <input type="submit" class="col-md-3 btn btn-success mt-3" value="Add a table">
    <input type="reset" class="col-md-3 btn btn-outline-danger mt-3" value="Reset">
</form>
@endsection
