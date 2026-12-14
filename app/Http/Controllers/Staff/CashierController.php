<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Http\Requests\SaleRequest;
use App\Models\Medicine;
use App\Models\Sale;
use App\Models\SalesChannel;
use App\Services\SaleService;
use Illuminate\Http\Request;
use RuntimeException;

class CashierController extends Controller
{
    public function index(Request $r)
    {
        $channels = SalesChannel::all()->keyBy('code');
        $code = $channels->has($r->channel) ? $r->channel : 'reguler';

        $medicines = Medicine::active()->withStock()->search($r->q)->orderBy('id')->get();
        $medicineJson = $medicines->mapWithKeys(fn ($m) => [$m->id => [
            'name' => $m->name, 'price' => $m->price, 'stock' => (int) $m->stock,
            'rx' => in_array($m->class, ['keras', 'psikotropika'], true),
        ]]);
        $transactions = Sale::with('channel')->whereDate('sold_at', today())->orderBy('sold_at')->get();

        return view('staff.cashier.index', [
            'channels' => $channels, 'channel' => $channels[$code], 'medicines' => $medicines,
            'medicineJson' => $medicineJson, 'transactions' => $transactions,
        ]);
    }

    public function store(SaleRequest $r, SaleService $service)
    {
        try {
            $sale = $service->create($r->user(), $r->channel, $r->payment_method, $r->items, $r->boolean('rx_checked'));
        } catch (RuntimeException $e) {   // termasuk InsufficientStock
            return back()->withInput()->with('error', $e->getMessage());
        }

        return redirect()->route('cashier.index', ['channel' => $r->channel])
            ->with('success', 'Transaksi ' . $sale->code . ' berhasil disimpan.');
    }
}
