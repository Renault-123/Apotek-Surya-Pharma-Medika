<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Batch;
use App\Models\Medicine;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class MedicineApiController extends Controller
{
    public function index(Request $r)
    {
        $q = Medicine::with('category')->withStock()->search($r->q);

        if ($r->filled('class')) {
            $q->where('class', $r->class);
        }

        if ($r->filled('category')) {
            $q->whereHas('category', fn ($w) => $w->where('slug', $r->category)->orWhere('id', $r->category));
        }

        $items = $q->orderBy('name')->get()->map(fn (Medicine $m) => [
            'id' => $m->id,
            'code' => $m->code,
            'name' => $m->name,
            'slug' => $m->slug,
            'category' => $m->category?->only(['id', 'name', 'slug']),
            'active_ingredient' => $m->active_ingredient,
            'class' => $m->class,
            'packaging' => $m->packaging,
            'unit' => $m->unit,
            'price' => $m->price,
            'min_stock' => $m->min_stock,
            'weekly_limit' => $m->weekly_limit,
            'stock' => (int) $m->stock,
            'is_active' => (bool) $m->is_active,
        ]);

        return response()->json(['data' => $items]);
    }

    public function show(Medicine $medicine)
    {
        $medicine->load(['category', 'batches' => fn ($b) => $b->orderBy('expiry_date')]);

        return response()->json([
            'data' => [
                'id' => $medicine->id,
                'code' => $medicine->code,
                'name' => $medicine->name,
                'slug' => $medicine->slug,
                'category' => $medicine->category?->only(['id', 'name', 'slug']),
                'active_ingredient' => $medicine->active_ingredient,
                'class' => $medicine->class,
                'packaging' => $medicine->packaging,
                'unit' => $medicine->unit,
                'price' => $medicine->price,
                'min_stock' => $medicine->min_stock,
                'weekly_limit' => $medicine->weekly_limit,
                'stock' => $medicine->stockNow(),
                'is_active' => (bool) $medicine->is_active,
                'batches' => $medicine->batches->map(fn (Batch $b) => [
                    'id' => $b->id,
                    'batch_number' => $b->batch_number,
                    'expiry_date' => $b->expiry_date,
                    'qty' => $b->qty,
                    'is_quarantined' => (bool) $b->is_quarantined,
                ])->values(),
            ],
        ]);
    }

    public function expiry(Request $r)
    {
        $days = max(1, (int) $r->input('hari', 90));

        $batches = Batch::with('medicine')
            ->where('is_quarantined', false)
            ->where('qty', '>', 0)
            ->whereDate('expiry_date', '<=', now()->addDays($days))
            ->orderBy('expiry_date')
            ->get()
            ->map(function (Batch $b) {
                $exp = Carbon::parse($b->expiry_date)->startOfDay();

                return [
                    'id' => $b->id,
                    'batch_number' => $b->batch_number,
                    'medicine_id' => $b->medicine_id,
                    'medicine_code' => $b->medicine?->code,
                    'medicine_name' => $b->medicine?->name,
                    'expiry_date' => $b->expiry_date,
                    'days_left' => (int) now()->startOfDay()->diffInDays($exp, false),
                    'qty' => $b->qty,
                ];
            });

        return response()->json([
            'horizon_days' => $days,
            'data' => $batches,
        ]);
    }
}