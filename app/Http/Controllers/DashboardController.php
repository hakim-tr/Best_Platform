<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pere;
use App\Models\Child;
use App\Models\ChildProgress;

class DashboardController extends Controller
{
  public function index()
{
    $userType = session('naw3almostkhdim');
    $userId   = session('id_dayalo');

    if (!$userType || !$userId) {
        return redirect()->route('login');
    }

    if ($userType == 'pere') {
        // استعمل الاسم childrenProgress
        $pere = Pere::with('children','games')->find($userId);
        return view('pere.dashboard', compact('pere'));
    } else {
        // استعمل الاسم pere
        $child = child::with('pere','games')->find($userId);
        return view('child.dashboard', compact('child'));
    }
}

}
