<?php

namespace App\Http\Livewire;

use App\Models\Reservation;
use App\Models\Table;
use App\Models\Repa;
use App\Models\User;
use Illuminate\Support\Carbon;
use Livewire\Component;

class DashboardContent extends Component
{
    public $activeMenu;

    protected $listeners = ['menuSelected'];

    public function mount()
    {
        $this->activeMenu = session('activeMenu', 'dashboard');
    }

    public function render()
    {
        $reservations = Reservation::all();
        $tables = Table::all();
        $repas = Repa::all();
        $clients = User::where('type', 'client')->get();

        return view('livewire.dashboard-content')->with([
           'reservations' => $reservations,
           'tables' => $tables,
           'repas' => $repas,
           'clients' => $clients,
        ]);
    }

    public function menuSelected($menu)
    {
        $this->activeMenu = $menu;
        session(['activeMenu' => $this->activeMenu]);
    }
}
