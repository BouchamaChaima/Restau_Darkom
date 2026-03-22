@extends('welcome')
@section('content')
<div class="container-fluid">
    <a href="{{url('repas/create')}}" class="btn btn-primary my-5">Create a dishe</a>
    <table class="table table-striped w-100 mx-auto table-bordered my-4">
        <thead>
            <tr>
                <th>#</th>
                <th>Name</th>
                <th>Category</th>
                <th>Price</th>
                <th>Description</th>
                <th>Photo</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @if(count($repas) > 0)
            @foreach($repas as $repa)
            <tr>
                <td class="py-5">{{$repa->id}}</td>
                <td class="py-5">{{$repa->nom}}</td>
                <td class="py-5">{{$repa->category}}</td>
                <td class="py-5">{{$repa->price}}</td>
                <td class="py-5">{{$repa->decription}}</td>
                <td>
                    <img src="{{asset('./imgs/'.$repa->photo)}}"  width="105px" height="105px" />
                </td>
                <td class="py-5">
                    <a href="{{route('repas.edit', $repa->id)}}" class="btn btn-success col-4">Edit</a>
                    <form class="d-inline" action="{{route('repas.destroy', $repa->id)}}" method="post">
                        @csrf
                        @method("DELETE")
                        <input class="btn btn-danger" type="submit" value="Delete" />
                    </form>
                </td>
            </tr>
            @endforeach
            @else
            <tr>
                <td colspan = 7>Pas d'repas</td>
            </tr>
            @endif
        </tbody>
    </table>
</div>
@endsection
