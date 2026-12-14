<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Http\Requests\ReturnFormRequest;
use App\Models\ReturnRequest;
use App\Models\Sale;
use App\Services\StockService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReturnController extends Controller
{
    public function index(Request $r)
    {
        $status = in_array($r->status, ['diajukan', 'disetujui', 'ditolak'], true) ? $r->status : null;
        $requests = ReturnRequest::with(['sale.channel', 'saleItem', 'requester', 'reviewer'])
            ->when($status, fn ($q, $s) => $q->where('status', $s))
            ->latest()->paginate(12)->withQueryString();

        return view('staff.returns.index', compact('requests', 'status'));
    }

    public function create()
    {
        return view('staff.returns.form', ['rr' => new ReturnRequest(['type' => 'pembatalan']), 'sales' => $this->sales()]);
    }

    public function store(ReturnFormRequest $r)
    {
        $next = (int) substr((string) ReturnRequest::max('code'), 4) + 1;
        ReturnRequest::create($this->clean($r->validated()) + [
            'code' => 'RTN-' . str_pad((string) $next, 3, '0', STR_PAD_LEFT),
            'requested_by' => $r->user()->id,
        ]);

        return redirect()->route('returns.index')->with('success', 'Pengajuan dikirim ke Owner.');
    }

    public function edit(ReturnRequest $returnRequest)
    {
        if ($returnRequest->status !== 'diajukan') {
            return redirect()->route('returns.index')->with('error', 'Pengajuan yang sudah diputuskan tidak dapat diubah.');
        }

        return view('staff.returns.form', ['rr' => $returnRequest, 'sales' => $this->sales($returnRequest->sale_id)]);
    }

    public function update(ReturnFormRequest $r, ReturnRequest $returnRequest)
    {
        if ($returnRequest->status !== 'diajukan') {
            return redirect()->route('returns.index')->with('error', 'Pengajuan yang sudah diputuskan tidak dapat diubah.');
        }
        $returnRequest->update($this->clean($r->validated()));

        return redirect()->route('returns.index')->with('success', 'Pengajuan diperbarui.');
    }

    public function destroy(ReturnRequest $returnRequest)
    {
        if ($returnRequest->status !== 'diajukan') {
            return back()->with('error', 'Pengajuan yang sudah diputuskan tidak dapat dihapus.');
        }
        $returnRequest->delete();

        return back()->with('success', 'Pengajuan dihapus.');
    }

    public function approve(Request $r, ReturnRequest $returnRequest, StockService $stock)
    {
        if ($returnRequest->status !== 'diajukan') {
            return back()->with('error', 'Pengajuan ini sudah diputuskan.');
        }
        $data = $r->validate(['review_note' => ['nullable', 'string', 'max:200'], 'restock' => ['nullable', 'boolean']]);
        $restock = $r->boolean('restock');

        DB::transaction(function () use ($returnRequest, $stock, $restock, $data, $r) {
            $sale = $returnRequest->sale;
            if ($returnRequest->type === 'pembatalan') {
                $sale->update(['status' => 'dibatalkan']);
                if ($restock) {
                    foreach ($sale->items as $item) {
                        $stock->restore('sale_item', $item->id, null, $r->user()->id);
                    }
                }
            } elseif ($restock) {
                $stock->restore('sale_item', $returnRequest->sale_item_id, $returnRequest->qty, $r->user()->id);
            }

            $returnRequest->update([
                'status' => 'disetujui', 'reviewed_by' => $r->user()->id, 'reviewed_at' => now(),
                'review_note' => $data['review_note'] ?? null, 'restock' => $restock,
            ]);
        });

        return back()->with('success', 'Pengajuan ' . $returnRequest->code . ' disetujui.');
    }

    public function reject(Request $r, ReturnRequest $returnRequest)
    {
        if ($returnRequest->status !== 'diajukan') {
            return back()->with('error', 'Pengajuan ini sudah diputuskan.');
        }
        $data = $r->validate(['review_note' => ['required', 'string', 'max:200']], [
            'review_note.required' => 'Catatan wajib diisi saat menolak pengajuan.',
        ]);

        $returnRequest->update([
            'status' => 'ditolak', 'reviewed_by' => $r->user()->id, 'reviewed_at' => now(),
            'review_note' => $data['review_note'], 'restock' => false,
        ]);

        return back()->with('success', 'Pengajuan ' . $returnRequest->code . ' ditolak.');
    }

    private function sales(?int $include = null)
    {
        return Sale::with(['items', 'channel'])->where('status', 'selesai')
            ->where(fn ($q) => $q->where('sold_at', '>=', now()->subDays(30))->orWhere('id', $include))
            ->latest('sold_at')->get();
    }

    private function clean(array $data): array
    {
        if ($data['type'] === 'pembatalan') {
            $data['sale_item_id'] = null;
            $data['qty'] = null;
        }

        return $data;
    }
}
