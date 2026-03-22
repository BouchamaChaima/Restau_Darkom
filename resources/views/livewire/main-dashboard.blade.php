<!-- Render default content here -->
<div class="row mb-2 bg-dark pb-5 text-light justify-content-evenly" style="height: 10%;">
    <div class="col-md-12 row dashboard-row1 justify-content-evenly">
        <div class="col-md-6 row align-items-center justify-content-between" style="height: 45%; width: 45%;">
            <img class="col-md-4" src="photos/reservationTotal.png" alt="Reservations Total" style="height: 90px; width: 90px;">
            <span class="col-md-8 fw-bold fs-4">
                Total reservations
                <span style="padding: 5px; border-radius: 50%; background: #dc0e0e;">
                    +{{count($reservations)}}
                </span>
            </span>
        </div>
        <div class="col-md-6 row align-items-center justify-content-between" style="height: 45%; width: 45%;">
            <img class="col-md-4" src="photos/repaTotal.png" alt="Repas Total" style="height: 90px; width: 90px;">
            <span class="col-md-8 fw-bold fs-4">
                Total repas
                <span style="padding: 5px; border-radius: 50%; background: #dc0e0e;">
                    +{{count($repas)}}
                </span>
            </span>
        </div>
        <div class="col-md-6 row align-items-center justify-content-between" style="height: 45%; width: 45%;">
            <img class="col-md-4" src="photos/clientTotal.png" alt="Clients Total" style="height: 75px; width: 90px;">
            <span class="col-md-8 fw-bold fs-4">
                Total clients
                <span style="padding: 5px; border-radius: 50%; background: #dc0e0e;">
                    +{{count($clients)}}
                </span>
            </span>
        </div>
        <div class="col-md-6 row align-items-center justify-content-between" style="height: 45%; width: 45%;">
            <img class="col-md-4" src="photos/tableTotal.png" alt="Tables Total" style="height: 90px; width: 90px;">
            <span class="col-md-8 fw-bold fs-4">
                Total tables
                <span style="padding: 5px; border-radius: 50%; background: #dc0e0e;">
                    +{{count($tables)}}
                </span>
            </span>
        </div>
    </div>
</div>
<div class="row" style="height: 9 0%;">
    <div class="col-md-5">
        <h2 class="text-center my-5" style="color: #dc0e0e;">Occupied Tables</h2>
        <div class="row">
            <div class="col-md-6">
                <h4>Today</h4>
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Table Number</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($occupiedTablesToday as $table)
                        <tr>
                            <td>{{ $table->num_table }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="col-md-6">
                <h4>This Hour</h4>
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Table Number</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($occupiedTablesHour as $table)
                        <tr>
                            <td>{{ $table->num_table }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-md-7">
        <h2 class="text-center my-5" style="color: #dc0e0e;">Recent clients</h2>
        <table class="table table-bordered table-striped table-dark">
            <thead>
                <tr>
                    <th>Client name</th>
                    <th>Email</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($recently_clients as $client)
                <tr>
                    <td>{{ $client->name }}</td>
                    <td>{{ $client->email }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="col-md-12 text-center">
        <h2 class="text-center my-5" style="color: #dc0e0e;">Reservation Overview</h2>

        <h4>Upcoming Reservations:</h4>
        <ul>
            @foreach ($upcomingReservations as $reservation)
                <li>{{ $reservation->date_reservation }} - {{ $reservation->user->name }}</li>
            @endforeach
        </ul>

        <h4>Recent Reservations:</h4>
        <ul>
            @foreach ($recentReservations as $reservation)
                <li>{{ $reservation->date_reservation }} - {{ $reservation->user->name }}</li>
            @endforeach
        </ul>
    </div>
</div>
