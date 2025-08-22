<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use Illuminate\Support\Facades\Auth;
use App\Models\Visiteur;


class VisiteurAuthController extends Controller
{
            
        public function showLogin()
        {
            return view('auth.visiteur.login');
        }

        public function login(Request $request)
        {
            $credentials = $request->only('email', 'password');
            if (Auth::guard('visiteur')->attempt($credentials)) {
                return redirect()->intended('/visiteurdashboard');
            }
            return back()->withErrors(['email' => 'Identifiants invalides']);
        }

        
        public function logout(Request $request)
{
    Auth::guard('visiteur')->logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect()->route('visiteur.login');
}



        public function showRegister()
        {
            return view('auth.visiteur.register');
        }

        public function register(Request $request)
        {
            $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|email|unique:visiteurs,email',
                'password' => 'required|string|min:6|confirmed',
            ]);

            $visiteur = Visiteur::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => bcrypt($request->password),
            ]);

            Auth::guard('visiteur')->login($visiteur);

            return redirect()->intended('/visiteur/login');
        }


}