<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\StockService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index(Request $r)
    {
        $tab = $r->tab === 'selesai' ? 'selesai' : 'aktif';
        $statuses = $tab === 'aktif' ? ['diterima', 'disiapkan', 'siap_diambil'] : ['selesai', 'dibatalkan'];
        $orders = Order::with('items')->whereIn('status', $statuses)->latest()->paginate(10)->withQueryString();

        return view('staff.orders.index', compact('orders', 'tab'));
    }

    public function advance(Order $order)
    {
        $next = $order->nextStatus();
        if (! $order->isActive() || ! $next) {
            return back()->with('error', 'Pesanan ini tidak dapat dimajukan lagi.');
        }
        $order->update(['status' => $next]);

        return back()->with('success', 'Pesanan #' . $order->code . ' menjadi ' . Order::STEPS[$next] . '.');
    }

    public function cancel(Order $order, StockService $stock)
    {
        if (! $order->isActive()) {
            return back()->with('error', 'Hanya pesanan aktif yang dapat dibatalkan.');
        }

        DB::transaction(function () use ($order, $stock) {
            foreach ($order->items as $item) {
                $stock->restore('order_item', $item->id, null, auth()->id());
            }
            $order->update(['status' => 'dibatalkan']);
        });

        return back()->with('success', 'Pesanan #' . $order->code . ' dibatalkan dan stok dikembalikan.');
    }
}
