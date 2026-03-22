@extends('index')
@section('content')
<form class="row w-50 mx-auto justify-content-between" action="{{route('tables.update', $table->id)}}" enctype="multipart/form-data" method="post" style="margin-top: 100px;">
    <h2 class="text-center my-5">Edit a dishe</h2>
    @csrf
    @method('PUT')
    <div class="form-group col-md-4 mt-3">
        <label for="num_table" class="form-label">Table number</label>
        <input type="text" value="{{$table->num_table}}" name="num_table" id="num_table" class="form-control">
    </div>
    <div class="form-group col-md-4 mt-3">
        <label for="seating_capacity" class="form-label">Seating capacity</label>
        <input type="text" value="{{$table->seating_capacity}}" name="seating_capacity" id="seating_capacity" class="form-control">
    </div>
    <div class="form-group col-md-4 mt-3">
        <label for="prix" class="form-label">Price</label>
        <input type="text" value="{{$table->prix}}" name="prix" id="prix" class="form-control">
    </div>
    <input type="submit" class="col-md-3 mt-3 btn btn-success" value="edit">
    <input type="reset" class="col-md-3 btn btn-outline-danger mt-3" value="Reset">
</form>

@endsection
