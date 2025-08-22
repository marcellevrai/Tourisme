<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use Illuminate\Http\Request;

use App\Models\Site;

class DashboardController extends Controller
{
    public function index()
{
    $sites = Site::all();
    $reservations = Reservation::with(['site', 'visiteur'])->latest()->get();

    return view('dashboard', compact('sites', 'reservations'));
}

    public function VisiteurIndex()
    {
        $sites = Site::paginate(6);
        return view('visiteur.dashboard', compact('sites'));

    }
    public function afficherMessages(Request $request)
{
    $messages = session()->get('messages', []);
    return view('admin.messages', compact('messages'));
}

}