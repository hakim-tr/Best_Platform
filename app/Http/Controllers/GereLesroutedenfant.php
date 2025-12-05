<?php

namespace App\Http\Controllers;

use App\Models\PlayerProgress;
use Illuminate\Http\Request;

class GereLesroutedenfant extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        return view('games.alphabet_fr');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return view('games.numbers_fr');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(PlayerProgress $playerProgress)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(PlayerProgress $playerProgress)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, PlayerProgress $playerProgress)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(PlayerProgress $playerProgress)
    {
        //
    }
}
