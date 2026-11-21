<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $orders = Order::with('user')
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->status))
            ->when($request->filled('search'), function ($q) use ($request) {
                $search = $request->search;
                $q->where(function ($sub) use ($search) {
                    $sub->where('code', 'like', "%{$search}%")
                        ->orWhere('recipient_name', 'like', "%{$search}%");
                });
            })
            ->latest('ordered_at')
            ->paginate(10);

        return view('admin.orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        $order->load(['user', 'items.product']);

        return view('admin.orders.show', compact('order'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $validated = $request->validate([
            'status' => ['required', 'in:pending,paid,processing,shipped,completed,cancelled'],
        ]);

        $newStatus = $validated['status'];
        $oldStatus = $order->status;

        // Cegah perubahan apa pun (termasuk pembatalan ulang dari tab lama) jika sudah cancelled
        if ($oldStatus === 'cancelled') {
            return back()->withErrors(['status' => 'Pesanan ini sudah dibatalkan sebelumnya.']);
        }

        DB::transaction(function () use ($order, $oldStatus, $newStatus, $request) {
            if ($newStatus === 'cancelled' && $oldStatus !== 'cancelled') {
                $order->load('items.product');

                foreach ($order->items as $item) {
                    if ($item->product) {
                        $item->product->increment('stock', $item->quantity);

                        StockMovement::create([
                            'product_id' => $item->product->id,
                            'type' => 'in',
                            'quantity' => $item->quantity,
                            'note' => 'Pembatalan pesanan ' . $order->code,
                            'movement_at' => now(),
                            'created_by' => $request->user()->id,
                        ]);
                    }
                }
            }

            $order->update(['status' => $newStatus]);
        });

        return back()->with('success', 'Status pesanan berhasil diperbarui.');
    }
}