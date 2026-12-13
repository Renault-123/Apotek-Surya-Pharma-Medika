<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Http\Requests\BatchRequest;
use App\Models\Batch;
use App\Models\Medicine;
use App\Services\StockService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ExpiryController extends Controller
{
    public function index(Request $r)
    {
        $tab = $r->tab ?? 'aktif';
        $medicines = Medicine::where('is_active', true)->orderBy('name')->get();

        $base = Batch::with('medicine.category');

        $counts = [
            'aktif' => (clone $base)->where('is_quarantined', false)->where('qty', '>', 0)->count(),
            'segera' => (clone $base)->where('is_quarantined', false)->where('qty', '>', 0)
                ->whereDate('expiry_date', '<=', now()->addDays(90))->count(),
            'karantina' => (clone $base)->where('is_quarantined', true)->count(),
        ];

        $q = Batch::with('medicine.category');
        if ($tab === 'karantina') {
            $q->where('is_quarantined', true)->orderByDesc('updated_at');
        } elseif ($tab === 'segera') {
            $q->where('is_quarantined', false)->where('qty', '>', 0)
                ->whereDate('expiry_date', '<=', now()->addDays(90))
                ->orderBy('expiry_date');
        } else {
            $q->where('is_quarantined', false)->where('qty', '>', 0)
                ->orderBy('expiry_date');
        }

        $batches = $q->paginate(12)->withQueryString();

        return view('staff.expiry.index', compact('batches', 'medicines', 'tab', 'counts'));
    }

    public function storeBatch(BatchRequest $r, StockService $stock)
    {
        $data = $r->validated();
        $medicine = Medicine::findOrFail($data['medicine_id']);

        DB::transaction(function () use ($stock, $medicine, $data) {
            $stock->receive(
                $medicine,
                $data['batch_number'],
                $data['expiry_date'],
                (int) $data['qty'],
                auth()->id()
            );
        });

        return redirect()->route('expiry.index')->with('ok', 'Batch baru berhasil ditambahkan dan stok diperbarui.');
    }

    public function quarantine(Batch $batch, StockService $stock)
    {
        DB::transaction(function () use ($stock, $batch) {
            $stock->quarantine($batch, auth()->id());
        });

        return redirect()->route('expiry.index')->with('ok', "Batch {$batch->batch_number} berhasil dipindahkan ke karantina.");
    }
}