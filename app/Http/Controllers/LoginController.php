<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pere;
use App\Models\Child;
use App\Models\ChildProgress;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        return view('login.login'); 
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        $pere = Pere::where('email', $request->email)->first();
        if ($pere && Hash::check($request->password, $pere->password)) {
            session(['naw3almostkhdim' => 'pere', 'id_dayalo' => $pere->id]);
            return redirect()->route('dashboard');
        }

        $child = child::where('email', $request->email)->first();
        if ($child && Hash::check($request->password, $child->password)) {
            session(['naw3almostkhdim' => 'child', 'id_dayalo' => $child->id]);
            return redirect()->route('dashboard');
        }

        return back()->with('success', 'Email ou mot de passe incorrect.');
    }

    public function logout()
    {
        session()->flush();
        return redirect()->route('login');
    }
}
