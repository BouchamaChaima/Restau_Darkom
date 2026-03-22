<div>
    <a href="{{url('reservations/create')}}" class="btn btn-primary mb-3 mt-5">Add a reservation</a>
    <table class="table table-dark table-striped">
        <tr>
            <th>Client Name</th>
            <th>Num table</th>
            <th>Time</th>
            <th>Date</th>
            <th>Actions</th>
        </tr>
        @if (count($reservations) > 0)
        @foreach ($reservations as $reservation)
        <tr>
            <td>{{$reservation->user->name}}</td>
            <td>{{$reservation->table->num_table}}</td>
            <td>{{$reservation->date_reservation}}</td>
            <td>{{$reservation->time_reservation}}</td>
            <td>
                <a href="{{route('reservations.edit', $reservation->id)}}" class="btn btn-success col-4">Edit</a>
                <form class="d-inline" action="{{route('reservations.destroy', $reservation->id)}}" method="post">
                    @csrf
                    @method("DELETE")
                    <input class="btn btn-danger" type="submit" value="Delete" />
                </form>
            </td>
        </tr>
        @endforeach
        @else
        <tr>
            <td colspan="5">No reservation yet</td>
        </tr>
        @endif
    </table>
</div>
