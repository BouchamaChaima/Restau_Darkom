<?php

namespace App\Http\Livewire;

use Livewire\Component;
use App\Models\Reservation;
use App\Models\Table;
use App\Models\Repa;
use App\Models\User;
use Illuminate\Support\Carbon;

class MainDashboard extends Component
{
    public function render()
    {
        $tables = Table::all();

        //this to get the current time
        $currentDateTime = Carbon::now();

        // the upcomming reservations
        $upcomingReservations = Reservation::where('date_reservation', '>=', $currentDateTime)
        ->orderBy('date_reservation')
        ->limit(5)
        ->get();

        //the recent reservations
        $recentReservations = Reservation::orderBy('created_at', 'desc')
        ->limit(5)
        ->get();

        //occupied tables this hour
        $occupiedTablesHour = Table::whereHas('reservations', function ($query) use ($currentDateTime) {
            $query->whereTime('time_reservation', '>=', $currentDateTime->format('H:i:s'))
                  ->whereTime('time_reservation', '<', $currentDateTime->addHour()->format('H:i:s'));
        })->get();

        //occupied tables today
        $occupiedTablesToday = Table::whereHas('reservations', function ($query) use ($currentDateTime) {
            $query->whereDate('date_reservation', $currentDateTime->toDateString());
        })->get();

        foreach ($tables as $table) {
            $occupied = $table->reservations()
                ->where('date_reservation', '>=', $currentDateTime)
                ->exists();

            $table->available = !$occupied;
        }

        //recently clients
        $recently_clients = User::where('type', 'client')->orderByDesc('created_at')
        ->limit(5)
        ->get();

        $reservations = Reservation::all();
        $repas = Repa::all();
        $clients = User::where('type', 'client')->get();

        return view('livewire.main-dashboard')->with([
            'occupiedTablesToday' => $occupiedTablesToday,
            'recently_clients' => $recently_clients,
            'recentReservations' => $recentReservations,
            'upcomingReservations' => $upcomingReservations,
            'reservations' => $reservations,
            'repas' => $repas,
            'clients' => $clients,
            'tables' => $tables,
            'occupiedTablesHour' => $occupiedTablesHour,
        ]);
    }
}
