<?php

namespace App\Http\Livewire;

use Livewire\Component;
use App\Models\Repa;
use Illuminate\Support\Facades\DB;
use Livewire\WithPagination;

class MenuSectionApp extends Component
{
    use WithPagination;

    public $selectedCategory;

    public function render()
    {
        $query = Repa::query();

        if (!empty($this->selectedCategory)) {
            $query->where('category', $this->selectedCategory);
        }

        $repas = $query->paginate(6);

        // Fetch distinct categories separately
        $categories = Repa::select('category')->distinct()->get();

        return view('livewire.menu-section-app', compact('categories', 'repas'));
    }
}
