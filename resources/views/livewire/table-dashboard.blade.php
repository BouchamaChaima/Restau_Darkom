<div>
    <a href="{{url('tables/create')}}" class="btn btn-primary mb-3 mt-5">Add a table</a>
    <table class="table table-striped table-dark w-100 mx-auto table-bordered my-4">
        {{$tables->links()}}
        <thead>
            <tr>
                <th>Table Number</th>
                <th>Seating Capacity</th>
                <th>Price</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @if(count($tables) > 0)
            @foreach($tables as $table)
            <tr>
                <td>{{$table->num_table}}</td>
                <td>{{$table->seating_capacity}}</td>
                <td>{{$table->prix}}</td>
                <td><strong>{{ $table->available ? 'Available' : 'Occupied' }} </strong></td>
                <td>
                    <a href="{{route('tables.edit', $table->id)}}" class="btn btn-success col-4">Edit</a>
                    <form class="d-inline" action="{{route('tables.destroy', $table->id)}}" method="post">
                        @csrf
                        @method("DELETE")
                        <input class="btn btn-danger" type="submit" value="Delete" />
                    </form>
                </td>
            </tr>
            @endforeach
            @else
            <tr>
                <td colspan = "4">No tables yet</td>
            </tr>
            @endif
        </tbody>
    </table>
    {{$tables->links()}}
</div>
