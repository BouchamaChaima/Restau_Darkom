<?php

namespace App\Http\Controllers;

use App\Models\Repa;
use Illuminate\Http\Request;

class RepaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $repas = Repa::all();
        return view('repas.all')->with('repas', $repas);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('repas.store');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'photo' => 'required',
        ]);
        $repa = new Repa;
        $repa->nom = $request->nom;
        $name = time().'_'.$request->photo->extension();
        $request->photo->move(public_path('imgs'), $name);
        $repa->photo = $name;
        $repa->decription = $request->decription;
        $repa->price = $request->price;
        $repa->category = $request->category;
        $repa->save();
        return redirect('/dashboard');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $repa = Repa::findOrFail($id);
        return view('repas.edit')->with('repa', $repa);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'photo' => 'required',
        ]);
        $repa = Repa::findOrFail($id);
        $photo = public_path('imgs/'.$repa->photo);
        if (file_exists($photo)) {
            unlink($photo);
            $repa->nom = $request->nom;
            $name = time().'_'.$request->photo->extension();
            $request->photo->move(public_path('imgs'), $name);
            $repa->photo = $name;
            $repa->decription = $request->decription;
            $repa->category = $request->category;
            $repa->price = $request->price;
            $repa->save();
            return redirect('repas');
        }
        $repa->nom = $request->nom;
        $name = time().'_'.$request->photo->extension();
        $request->photo->move(public_path('imgs'), $name);
        $repa->photo = $name;
        $repa->decription = $request->decription;
        $repa->category = $request->category;
        $repa->price = $request->price;
        $repa->save();
        return redirect('/dashboard');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $repa = Repa::findOrFail($id);
        $photo = public_path('imgs/'.$repa->photo);
        if (file_exists($photo)) {
            unlink($photo);
        }
        $repa->delete();
        return redirect('/dashboard');
    }
}
