<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'customer_name' => 'required|string|max:100',
            'phone' => 'required|string|max:20',
            'table_number' => 'nullable|string|max:10',
            'note' => 'nullable|string|max:500',
        ]);

        $cart = session('cart', []);
        $menus = Menu::whereIn('id', array_keys($cart))->where('is_available', true)->get();

        if ($menus->isEmpty()) {
            return redirect()->route('menu')->with('error', 'Keranjang masih kosong.');
        }

        $order = DB::transaction(function () use ($data, $cart, $menus) {
            $order = Order::create($data + [
                'total' => 0,
                'status' => 'baru',
                'served_by' => gethostname(),
            ]);

            $total = 0;
            foreach ($menus as $menu) {
                $qty = $cart[$menu->id];
                $subtotal = $menu->price * $qty;
                $total += $subtotal;

                OrderItem::create([
                    'order_id' => $order->id,
                    'menu_id' => $menu->id,
                    'name' => $menu->name,
                    'price' => $menu->price,
                    'qty' => $qty,
                    'subtotal' => $subtotal,
                ]);
            }

            $order->update(['total' => $total]);

            return $order;
        });

        session()->forget('cart');

        return redirect()->route('order.show', $order);
    }

    public function show(Order $order)
    {
        $order->load('items');

        return view('order-success', compact('order'));
    }
}
