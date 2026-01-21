<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    // Place an order
    public function store(Request $request)
    {
        $user = $request->user();

        // Get user's cart
        $cart = Cart::where('user_id', $user->id)->with('items.product')->first();

        if (!$cart || $cart->items->isEmpty()) {
            return response()->json(['message' => 'Cart is empty'], 400);
        }

        return DB::transaction(function () use ($user, $cart) {
            $totalPrice = 0;
            $orderItemsData = [];

            // Calculate total and prepare order items
            foreach ($cart->items as $cartItem) {
                // Check stock again (optional but recommended)
                if ($cartItem->product->stock < $cartItem->quantity) {
                    throw new \Exception("Product {$cartItem->product->name} is out of stock");
                }

                $price = $cartItem->product->price;
                $totalPrice += $price * $cartItem->quantity;

                $orderItemsData[] = [
                    'product_id' => $cartItem->product_id,
                    'quantity' => $cartItem->quantity,
                    'price' => $price,
                ];

                // Deduct stock
                $cartItem->product->decrement('stock', $cartItem->quantity);
            }

            // Create Order
            $order = Order::create([
                'user_id' => $user->id,
                'total_price' => $totalPrice,
                'status' => 'pending',
            ]);

            // Create Order Items
            foreach ($orderItemsData as $itemData) {
                $order->items()->create($itemData);
            }

            // Clear Cart
            $cart->items()->delete();
            $cart->delete();

            // Send Email
            try {
                \Illuminate\Support\Facades\Mail::to($user)->send(new \App\Mail\OrderPlaced($order));
            } catch (\Exception $e) {
                // Log email failure but don't fail the order transaction
                \Illuminate\Support\Facades\Log::error("Failed to send order email: " . $e->getMessage());
            }

            return response()->json(['message' => 'Order placed successfully', 'order' => $order]);
        });
    }

    // View Order History
    public function index(Request $request)
    {
        $orders = Order::where('user_id', $request->user()->id)
            ->with('items.product')
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json($orders);
    }

    // View Admin All Orders (Optional for now, but good to have)
    public function adminIndex(Request $request)
    {
        if ($request->user()->role !== 'admin') {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $orders = Order::with('user', 'items.product')
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json($orders);
    }
    public function adminStats(Request $request)
    {
        if ($request->user()->role !== 'admin') {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $totalOrders = Order::count();
        $totalRevenue = Order::sum('total_price');

        return response()->json([
            'total_orders' => $totalOrders,
            'total_revenue' => $totalRevenue
        ]);
    }
}
