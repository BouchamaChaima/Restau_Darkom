<?php

namespace App\Http\Livewire;

use Livewire\Component;
use App\Models\Repa;
use Illuminate\Http\Request;
use Livewire\WithPagination;

class RepaDashboard extends Component
{
    use WithPagination;
    public function render()
    {
        $repas = Repa::simplePaginate(3);
        return view('livewire.repa-dashboard')->with('repas', $repas);
    }
}
