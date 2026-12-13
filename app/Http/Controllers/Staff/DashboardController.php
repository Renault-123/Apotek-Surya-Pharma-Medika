<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Batch;
use App\Models\Medicine;
use App\Models\ReturnRequest;
use App\Models\Sale;

class DashboardController extends Controller
{
    public function index()
    {
        $sum = fn (string $code) => Sale::where('status', 'selesai')->whereDate('sold_at', today())
            ->whereHas('channel', fn ($q) => $q->where('code', $code))->sum('total');

        $cards = [
            'reguler' => $sum('reguler'),
            'grabmart' => $sum('grabmart'),
            'halodoc' => $sum('halodoc'),
            'retur' => ReturnRequest::where('status', 'disetujui')
                ->whereMonth('reviewed_at', now()->month)->whereYear('reviewed_at', now()->year)->count(),
        ];

        $live = Batch::with('medicine')->where('status', 'tersedia')->where('qty', '>', 0);
        $near = (clone $live)->whereDate('expiry_date', '<=', today()->addDays(30))->orderBy('expiry_date')->get();
        $soon = (clone $live)->whereDate('expiry_date', '>', today()->addDays(30))
            ->whereDate('expiry_date', '<=', today()->addDays(90))->orderBy('expiry_date')->get();
        $empty = Medicine::active()->withStock()->get()->filter(fn ($m) => (int) $m->stock === 0)->values();

        return view('staff.dashboard', compact('cards', 'near', 'soon', 'empty'));
    }
}
