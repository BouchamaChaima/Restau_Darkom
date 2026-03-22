<?php

namespace App\Http\Controllers;

use App\Models\Table;
use Illuminate\Http\Request;

class TableController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $tables = Table::paginate(10);
        return view('tables.all')->with('tables', $tables);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('tables.store');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'num_table' => 'required|integer',
            'seating_capacity' => 'required|integer|max:16|min:2',
            'prix' => 'required|integer',
        ]);

        $table = new Table();
        $table->num_table = $request->input('num_table');
        $table->seating_capacity = $request->input('seating_capacity');
        $table->prix = $request->input('prix');
        $table->save();
        return redirect('/dashboard');
    }

    /**
     * Display the specified resource.
     */
    public function show(Table $table)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $table = Table::findOrFail($id);
        return view('tables.edit')->with('table', $table);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'num_table' => 'required|integer',
            'seating_capacity' => 'required|integer|max:16|min:2',
            'prix' => 'required|integer',
        ]);

        $table = Table::findOrFail($id);
        $table->num_table = $request->input('num_table');
        $table->seating_capacity = $request->input('seating_capacity');
        $table->prix = $request->input('prix');
        $table->save();
        return redirect('/dashboard');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $table = Table::findOrFail($is);
        $table->delete();
        return redirect('/dashboard');
    }
}

