<?php

namespace App\Http\Livewire;

use Livewire\Component;
use App\Models\Repa;
use Illuminate\Support\Facades\DB;

class Category extends Component
{
    public $selectedCategory = "main course";

    public function render()
    {
        $query = DB::table('repas');
        if(!empty($this->selectedCategory)) {
            $query->where('category', $this->selectedCategory)
            ->inRandomOrder()
            ->limit(6)
            ->get();
        }
        $repas = $query->limit(6)->get();
        return view('livewire.category')->with('repas', $repas);
    }
}
