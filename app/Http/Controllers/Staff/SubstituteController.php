<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Medicine;
use Illuminate\Http\Request;

class SubstituteController extends Controller
{
    public function index(Request $r)
    {
        $outOfStock = Medicine::active()
            ->with('category')
            ->withStock()
            ->search($r->q)
            ->orderBy('name')
            ->get()
            ->filter(fn (Medicine $m) => (int) $m->stock === 0)
            ->values()
            ->map(function (Medicine $m) {
                $m->substituteList = $m->substitutes();

                return $m;
            });

        return view('staff.substitutes.index', compact('outOfStock'));
    }
}