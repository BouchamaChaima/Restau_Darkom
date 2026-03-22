<?php

namespace App\Http\Livewire;

use App\Models\Reservation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\Table;
use App\Models\User;
use Livewire\WithPagination;

use Livewire\Component;

class ReservationDashboard extends Component
{
    use WithPagination;

    public function render()
    {
        $reservations = Reservation::paginate(5);
        return view('livewire.reservation-dashboard')->with('reservations', $reservations);
    }
}
