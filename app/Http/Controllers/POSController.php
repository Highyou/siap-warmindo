<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Menu;
use App\Models\Category;
use Illuminate\Support\Facades\DB;

class POSController extends Controller
{
    public function index()
    {
        $categories = Category::where('user_id', auth()->id())
            ->with(['menus' => function($query) {
                $query->where('is_available', true);
            }])
            ->orderBy('order')
            ->get();

        return view('pos.index', compact('categories'));
    }

    public function createOrder(Request $request)
    {
        $validated = $request->validate([
            'items' => 'required|array|min:1',
            'items.*.menu_id' => 'required|exists:menus,id',
            'items.*.quantity' => 'required|integer|min:1',
            'payment_method' => 'required|in:cash,qris',
            'notes' => 'nullable|string'
        ]);

        try {
            DB::beginTransaction();

            // Create order
            $order = Order::create([
                'user_id' => auth()->id(),
                'order_number' => Order::generateOrderNumber(),
                'total_amount' => 0,
                'payment_method' => $validated['payment_method'],
                'status' => 'pending',
                'notes' => $validated['notes'] ?? null
            ]);

            $totalAmount = 0;

            // Create order items
            foreach ($validated['items'] as $item) {
                $menu = Menu::findOrFail($item['menu_id']);
                $subtotal = $menu->price * $item['quantity'];

                OrderItem::create([
                    'order_id' => $order->id,
                    'menu_id' => $menu->id,
                    'menu_name' => $menu->name,
                    'quantity' => $item['quantity'],
                    'price' => $menu->price,
                    'subtotal' => $subtotal
                ]);

                $totalAmount += $subtotal;
            }

            // Update total amount
            $order->update(['total_amount' => $totalAmount]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Pesanan berhasil dibuat!',
                'order' => $order->load('items')
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Gagal membuat pesanan: ' . $e->getMessage()
            ], 500);
        }
    }

    public function updateStatus(Request $request, Order $order)
    {
        // Check ownership
        if ($order->user_id !== auth()->id()) {
            abort(403);
        }

        $validated = $request->validate([
            'status' => 'required|in:pending,cooking,ready,completed,cancelled'
        ]);

        $order->update($validated);

        if ($validated['status'] === 'completed') {
            $order->update(['completed_at' => now()]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Status pesanan berhasil diupdate!',
            'order' => $order
        ]);
    }

    public function getOrders()
    {
        $orders = Order::where('user_id', auth()->id())
            ->whereDate('created_at', today())
            ->whereIn('status', ['pending', 'cooking', 'ready'])
            ->with('items.menu')
            ->latest()
            ->get();

        return response()->json($orders);
    }
}
