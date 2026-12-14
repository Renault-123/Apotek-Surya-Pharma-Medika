<?php

namespace App\Http\Controllers\Store;

use App\Http\Controllers\Controller;
use App\Http\Requests\BuyerRequest;
use App\Models\Medicine;
use App\Models\User;
use App\Services\CartService;
use App\Services\NikQuota;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function __construct(private CartService $cart) {}

    public function index(Request $r)
    {
        $user = $r->user();
        $lines = $this->cart->lines($user->nik_hash);
        $total = $lines->sum('subtotal');
        $hasLimited = $lines->contains(fn ($l) => (bool) $l['medicine']->weekly_limit);

        return view('store.cart', compact('lines', 'total', 'hasLimited', 'user'));
    }

    public function add(Request $r)
    {
        $data = $r->validate([
            'medicine_id' => ['required', 'exists:medicines,id'],
            'qty' => ['required', 'integer', 'min:1', 'max:99'],
        ]);

        $m = Medicine::active()->whereIn('class', ['bebas', 'bebas_terbatas'])->find($data['medicine_id']);
        if (! $m) {
            return back()->with('error', 'Obat ini tidak tersedia untuk pemesanan online.');
        }

        $user = $r->user();
        if ($m->weekly_limit && ! $user->hasNik()) {
            session(['pending_add' => [$m->id, (int) $data['qty']], 'need_buyer' => true]);

            return redirect()->route('cart.index')
                ->with('warning', 'Lengkapi data diri pembeli untuk verifikasi kuota obat terbatas.');
        }

        [$type, $msg] = $this->addTo($m, (int) $data['qty'], $user);

        return back()->with($type, $msg);
    }

    public function update(Request $r, Medicine $medicine)
    {
        $data = $r->validate(['qty' => ['required', 'integer', 'min:0', 'max:99']]);
        $max = $this->cart->maxAllowed($medicine, $r->user()->nik_hash);
        $qty = min((int) $data['qty'], $max);
        $this->cart->put($medicine->id, $qty);

        $adjusted = $qty < (int) $data['qty'];

        return redirect()->route('cart.index')
            ->with($adjusted ? 'warning' : 'success', $adjusted
                ? 'Jumlah disesuaikan menjadi ' . $qty . ' karena batas stok atau kuota NIK.'
                : 'Keranjang diperbarui.');
    }

    public function remove(Medicine $medicine)
    {
        $this->cart->put($medicine->id, 0);

        return redirect()->route('cart.index')->with('success', 'Obat dihapus dari keranjang.');
    }

    // Modal Data Diri Pembeli
    public function buyer(BuyerRequest $r)
    {
        $r->user()->update([
            'name' => $r->name, 'phone' => $r->phone,
            'nik_hash' => NikQuota::hash($r->nik), 'nik_masked' => NikQuota::mask($r->nik),
        ]);

        $flash = ['success', 'Data diri tersimpan.'];
        if ($pending = session()->pull('pending_add')) {
            $m = Medicine::find($pending[0]);
            if ($m) {
                $flash = $this->addTo($m, $pending[1], $r->user()->fresh());
            }
        }

        return redirect()->route('cart.index')->with($flash[0], $flash[1]);
    }

    private function addTo(Medicine $m, int $qty, User $user): array
    {
        $max = $this->cart->maxAllowed($m, $user->nik_hash);
        if ($max <= 0) {
            return ['error', $m->name . ' tidak dapat ditambahkan (stok habis atau kuota NIK minggu ini sudah terpakai).'];
        }

        $want = $this->cart->qty($m->id) + $qty;
        $final = min($want, $max);
        $this->cart->put($m->id, $final);

        return $final < $want
            ? ['warning', 'Jumlah disesuaikan menjadi ' . $final . ' karena batas stok atau kuota NIK.']
            : ['success', $m->name . ' ditambahkan ke keranjang.'];
    }
}
