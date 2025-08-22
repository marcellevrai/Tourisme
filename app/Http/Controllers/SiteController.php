<?php

namespace App\Http\Controllers;

use App\Models\Site;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SiteController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
        'nom' => 'required|string|max:255',
        'localisation' => 'required|string',
        'image' => 'nullable|image|max:2048',
    ]);

    $imagePath = null;

    if ($request->hasFile('image')) {
        $imagePath = $request->file('image')->store('sites', 'public');
    }

    Site::create([
        'nom' => $request->nom,
        'localisation' => $request->localisation,
        'image' => $imagePath,
    ]);

    return redirect()->back()->with('success', 'Site ajouté avec succès.');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
{
    $site = Site::findOrFail($id);
    return view('visiteur.show', compact('site'));
}


    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Site $site)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Site $site)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */

    public function destroy($id)
    {
        $site = Site::findOrFail($id);
        if ($site->image) {
            Storage::delete('public/' . $site->image);
        }
        $site->delete();
        return redirect()->back()->with('success', 'Site supprimé avec succès.');
    }


public function showContact()
{
    return view('visiteur.contact');
}

public function submitContact(Request $request)
{
    $request->validate([
        'nom' => 'required|string|max:255',
        'prenom' => 'required|string|max:255',
        'email' => 'required|email|max:255',
        'message' => 'required|string|min:10',
    ]);

    $message = [
        'nom' => $request->nom,
        'prenom' => $request->prenom,
        'email' => $request->email,
        'message' => $request->message,
        'date' => now()->toDateTimeString(),
    ];

    $messages = session()->get('messages', []);
    $messages[] = $message;
    session()->put('messages', $messages);

    return back()->with('success', 'Votre message a bien été envoyé !');
}
public function deleteMessage($index)
{
    $messages = session()->get('messages', []);

    if (isset($messages[$index])) {
        unset($messages[$index]);
        session()->put('messages', array_values($messages)); // Réindexer proprement
    }

    return back()->with('success', 'Message supprimé avec succès.');
}


    
    
}
