<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Child;
use App\Models\ChildProgress;
use App\Models\Pere;

class ChildController extends Controller
{
   
    public function index()
    {
        return response()->json(Child::with('pere')->get());
    }

    
public function store(Request $request)
{
    $validated = $request->validate([
        'name' => 'nullable|string',
        'prenom' => 'nullable|string',
        'email' => 'nullable|email',
        'password' => 'nullable|string|min:6',
        'code_pere' => 'nullable|string|exists:table_pere,code',
    ]);

    $child = child::create([
        'name' => $validated['name'] ?? null,
        'prenom' => $validated['prenom'] ?? null,
        'email' => $validated['email'] ?? null,
        'password' => isset($validated['password']) ? bcrypt($validated['password']) : null,
        'code_pere' => $validated['code_pere'] ?? null,
    ]);

    session([
        'naw3almostkhdim' => 'child',
        'id_dayalo' => $child->id
    ]);

    return redirect()->route('dashboard')->with('success', 'تم إنشاء حساب الطفل بنجاح!');

}

    public function show($id)
    {
        $child = Child::with('pere')->findOrFail($id);
        return view('child.show',compact('child'));
    }
     public function dashboard($childId)
    {
        // استرجاع الطفل مع جميع الألعاب ديالو
        $child = Child::with('games')->findOrFail($childId);

        return view('child.dashboard', compact('child'));
    }
}
