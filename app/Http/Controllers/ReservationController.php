<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\Table;

use Illuminate\Support\Carbon;


use App\Models\User;

class ReservationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $reservations = Reservation::paginate(10);
        return view('all.reservations')->with('reservations',$reservations);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return redirect('/');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validate the form data
        $validatedData = $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'phone' => 'required',
            'guests' => 'required|integer|min:1|max:8',
            'date' => 'required|date',
            'time' => 'required|min:1|max:3',
            'message' => 'nullable',
        ]);

        // Find or create the client user
        $clientUser = User::firstOrCreate(
            ['email' => $validatedData['email']],
            [
                'name' => $validatedData['name'],
                'phone' => $validatedData['phone'],
                'type' => 'client',
                'password' => Hash::make('clientPassword'),
            ]
        );

        $table = Table::where('seating_capacity','<=', $validatedData['guests'])->first();

        $reservationDate = Carbon::parse($validatedData['date']);
        if ($reservationDate->isPast()) {
            return redirect()->back()->with('error', 'Invalid reservation date. Please choose a future date.');
        }

        $reservation = new Reservation();
        $reservation->user_id = $clientUser->id;
        $reservation->table_id = $table->id;
        $reservation->date_reservation = $reservationDate;
        $reservation->time_reservation = $validatedData['time'].':00';

        $reservation->save();

        return redirect()->back()->with('success', 'Reservation made successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Reservation $reservation)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $reservation = Reservation::findOrFail($id);
        return view('reservations.edit')->with('reservation', $reservation);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validatedData = $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'phone' => 'required',
            'guests' => 'required|integer|min:1|max:8',
            'date' => 'required|date',
            'time' => 'required|min:1|max:3',
            'message' => 'nullable',
        ]);

        // Find or create the client user
        $clientUser = User::firstOrCreate(
            ['email' => $validatedData['email']],
            [
                'name' => $validatedData['name'],
                'phone' => $validatedData['phone'],
                'type' => 'client',
                'password' => Hash::make('clientPassword'),
            ]
        );

        $table = Table::where('seating_capacity','<=', $validatedData['guests'])->first();

        $reservationDate = Carbon::parse($validatedData['date']);

        $reservation = Reservation::findOrFail($id);
        $reservation->user_id = $clientUser->id;
        $reservation->table_id = $table->id;
        $reservation->date_reservation = $reservationDate;
        $reservation->time_reservation = $validatedData['time'].':00';

        $reservation->save();

        return redirect('dashboard');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $reservation = Reservation::findOrFail($id)->delete();
        return redirect('dashboard');
    }
}

