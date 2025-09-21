<?php

namespace App\Http\Controllers\Api\v1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;

class AdminOrderController extends Controller
{
    public function index(Request $r)
    {
        $q = Order::with('items');
        if ($st = $r->query('status')) $q->where('status', $st);
        return $q->latest()->paginate(20);
    }

    public function show(Order $order)
    {
        return $order->load(['items','payment','user']);
    }

    public function update(Request $r, Order $order)
    {
        $data = $r->validate([
            'status' => 'required|in:pending,paid,shipped,completed,canceled'
        ]);
        $order->update(['status' => $data['status']]);
        return $order->fresh();
    }
}
