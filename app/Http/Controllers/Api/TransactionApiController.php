<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\ReturnRequest;
use App\Models\Sale;
use Illuminate\Http\Request;

class TransactionApiController extends Controller
{
    public function orders(Request $r)
    {
        $p = Order::with('items')->when($r->status, fn ($q, $v) => $q->where('status', $v))->latest()->paginate(15)->withQueryString();
        $p->getCollection()->transform(fn ($o) => $this->orderMap($o));

        return response()->json($p);
    }

    public function order(Order $order)
    {
        return response()->json(['data' => $this->orderMap($order->load('items'))]);
    }

    public function sales(Request $r)
    {
        $p = Sale::with(['items', 'channel', 'cashier'])
            ->when($r->channel, fn ($q, $v) => $q->whereHas('channel', fn ($c) => $c->where('code', $v)))
            ->when($r->status, fn ($q, $v) => $q->where('status', $v))
            ->latest('sold_at')->paginate(15)->withQueryString();
        $p->getCollection()->transform(fn ($s) => $this->saleMap($s));

        return response()->json($p);
    }

    public function sale(Sale $sale)
    {
        return response()->json(['data' => $this->saleMap($sale->load(['items', 'channel', 'cashier']))]);
    }

    public function returns(Request $r)
    {
        $p = ReturnRequest::with(['sale', 'saleItem', 'requester', 'reviewer'])
            ->when($r->type, fn ($q, $v) => $q->where('type', $v))
            ->when($r->status, fn ($q, $v) => $q->where('status', $v))
            ->latest()->paginate(15)->withQueryString();
        $p->getCollection()->transform(fn ($x) => $this->returnMap($x));

        return response()->json($p);
    }

    public function returnShow(ReturnRequest $returnRequest)
    {
        return response()->json(['data' => $this->returnMap($returnRequest->load(['sale', 'saleItem', 'requester', 'reviewer']))]);
    }

    private function orderMap(Order $o): array
    {
        return [
            'id' => $o->id, 'code' => $o->code, 'buyer_name' => $o->buyer_name, 'nik_masked' => $o->nik_masked,
            'delivery_method' => $o->delivery_method, 'status' => $o->status, 'total' => $o->total,
            'estimated_ready_at' => $o->estimated_ready_at?->toIso8601String(), 'created_at' => $o->created_at->toIso8601String(),
            'items' => $o->items->map(fn ($i) => $i->only(['medicine_name', 'qty', 'unit_price', 'subtotal']))->values(),
        ];
    }

    private function saleMap(Sale $s): array
    {
        return [
            'id' => $s->id, 'code' => $s->code, 'channel' => $s->channel->code, 'cashier' => $s->cashier->name,
            'payment_method' => $s->payment_method, 'total' => $s->total, 'commission_amount' => $s->commission_amount,
            'net_received' => $s->net_received, 'status' => $s->status, 'sold_at' => $s->sold_at->toIso8601String(),
            'items' => $s->items->map(fn ($i) => $i->only(['medicine_name', 'qty', 'unit_price', 'subtotal']))->values(),
        ];
    }

    private function returnMap(ReturnRequest $x): array
    {
        return [
            'id' => $x->id, 'code' => $x->code, 'type' => $x->type, 'sale_code' => $x->sale->code,
            'item' => $x->saleItem?->medicine_name, 'qty' => $x->qty, 'reason' => $x->reason, 'status' => $x->status,
            'requested_by' => $x->requester->name, 'reviewed_by' => $x->reviewer?->name,
            'reviewed_at' => $x->reviewed_at?->toIso8601String(), 'review_note' => $x->review_note, 'restock' => $x->restock,
        ];
    }
}
