<?php

namespace App\Http\Controllers\Store;

use App\Http\Controllers\Controller;
use App\Http\Requests\CheckoutRequest;
use App\Models\Order;
use App\Services\CartService;
use App\Services\OrderService;
use Illuminate\Http\Request;
use RuntimeException;

class OrderController extends Controller
{
    public function index(Request $r)
    {
        $tab = $r->tab === 'riwayat' ? 'riwayat' : 'berjalan';
        $statuses = $tab === 'berjalan' ? ['diterima', 'disiapkan', 'siap_diambil'] : ['selesai', 'dibatalkan'];
        $orders = $r->user()->orders()->with('items.medicine')->whereIn('status', $statuses)->latest()->get();

        return view('store.orders', compact('orders', 'tab'));
    }

    public function store(CheckoutRequest $r, OrderService $service)
    {
        if ($service->needsBuyerData($r->user())) {
            return redirect()->route('cart.index')->with('need_buyer', true)
                ->with('warning', 'Lengkapi data diri pembeli terlebih dahulu.');
        }

        try {
            $order = $service->place($r->user(), $r->delivery_method, $r->address);
        } catch (RuntimeException $e) {   // termasuk InsufficientStock
            return redirect()->route('cart.index')->with('error', $e->getMessage());
        }

        return redirect()->route('orders.index')->with('success', 'Pesanan #' . $order->code . ' diterima. Kami akan menyiapkannya.');
    }

    // Beli Lagi: isi keranjang dari pesanan lama sesuai stok dan kuota saat ini
    public function reorder(Request $r, Order $order, CartService $cart)
    {
        abort_unless($order->user_id === $r->user()->id, 403);

        $skipped = [];
        foreach ($order->items()->with('medicine')->get() as $item) {
            $m = $item->medicine;
            $max = $m->is_active ? $cart->maxAllowed($m, $r->user()->nik_hash) : 0;
            $qty = min($item->qty, $max);
            if ($qty > 0) {
                $cart->put($m->id, $qty);
            } else {
                $skipped[] = $m->name;
            }
        }

        $flash = $skipped ? ['warning', 'Tidak dapat ditambahkan: ' . implode(', ', $skipped) . '.'] : ['success', 'Obat dari pesanan lama dimasukkan ke keranjang.'];

        return redirect()->route('cart.index')->with($flash[0], $flash[1]);
    }
}
