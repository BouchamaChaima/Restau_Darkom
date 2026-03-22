<?php

namespace App\Http\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Table;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class TableDashboard extends Component
{
    use WithPagination;
    public function render()
    {
        
        $tables = Table::paginate(5);

        //this to get the current time
        $currentDateTime = Carbon::now();

        foreach ($tables as $table) {
            $occupied = $table->reservations()
                ->where('date_reservation', '>=', $currentDateTime)
                ->exists();

            $table->available = !$occupied;
        }

        return view('livewire.table-dashboard')
        ->with(['tables' => $tables]);
    }
}
