<?php

namespace App\Http\Livewire;

use Livewire\Component;
use App\Models\User;
use Livewire\WithPagination;

class ClientDashboard extends Component
{
    use WithPagination;
    public function render()
    {
        $clients = User::where('type', 'client')->paginate(5);
        return view('livewire.client-dashboard')->with('clients', $clients);
    }
}
