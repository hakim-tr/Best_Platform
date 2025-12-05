<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pere;
use Illuminate\Support\Str;

class PereController extends Controller
{
    
    public function index()
    {
        $pere=Pere::findOrFail(session('pere_id'));
        return  view ('pere.dashboard',compact('pere'));
    }

   
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string',
            'prenom' => 'required|string',
            'email' => 'required|email|unique:table_pere,email',
            'password' => 'required|string|min:6',
        ]);

       
        $code = 'P-' . rand(100000, 999999);

        $pere = Pere::create([
            'name' => $validated['name'],
            'prenom' => $validated['prenom'],
            'email' => $validated['email'],
            'password' => bcrypt($validated['password']),
            'code' => $code,
        ]);
  session([
        'naw3almostkhdim' => 'pere',
        'id_dayalo' => $pere->id
    ]);
         return redirect()->route('dashboard')->with('success', 'تم إنشاء حساب ولي الأمر بنجاح!');
    }

    
    public function show($id)
    {
        $pere = Pere::with('enfants')->findOrFail($id);
        return view('pere.show',compact('pere'));
    }
}
