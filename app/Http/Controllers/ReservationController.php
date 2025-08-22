<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use Illuminate\Http\Request;

class ReservationController extends Controller
{
    public function store(Request $request)
{
    $request->validate([
        'site_id' => 'required|exists:sites,id',
        'date_reservation' => 'required|date',
        'nombre_personnes' => 'required|integer|min:1',
    ]);
    

    Reservation::create([
        'visiteur_id' => auth()->guard('visiteur')->id(),
        'site_id' => $request->site_id,
        'date_reservation' => $request->date_reservation,
        'nombre_personnes' => $request->nombre_personnes,
    ]);

    return back()->with('success', 'Réservation effectuée avec succès !');
}

}
