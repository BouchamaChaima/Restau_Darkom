<div>
    <a href="" class="btn btn-primary mb-3 mt-5">Add a client</a>
    <table class="table table-striped table-dark w-100 mx-auto table-bordered my-4">
        {{$clients->links()}}
        <thead>
            <tr>
                <th>#</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @if(count($clients) > 0)
            @foreach($clients as $client)
            <tr>
                <td>{{$client->id}}</td>
                <td>{{$client->name}}</td>
                <td>{{$client->email}}</td>
                <td>{{$client->phone}}</td>
                <td>
                    <a href="" class="btn btn-success col-4">Edit</a>
                    <form class="d-inline" action="" method="post">
                        @csrf
                        @method("DELETE")
                        <input class="btn btn-danger" type="submit" value="Delete" />
                    </form>
                </td>
            </tr>
            @endforeach
            @else
            <tr>
                <td colspan = "7">No meals yet</td>
            </tr>
            @endif
        </tbody>
    </table>
    {{$clients->links()}}
</div>
