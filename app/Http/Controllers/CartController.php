<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $cart = session('cart', []);
        $menus = Menu::whereIn('id', array_keys($cart))->get();

        $items = $menus->map(fn ($m) => [
            'menu' => $m,
            'qty' => $cart[$m->id],
            'subtotal' => $m->price * $cart[$m->id],
        ]);

        $total = $items->sum('subtotal');

        return view('cart', compact('items', 'total'));
    }

    public function add(Menu $menu)
    {
        $cart = session('cart', []);
        $cart[$menu->id] = ($cart[$menu->id] ?? 0) + 1;
        session(['cart' => $cart]);

        return back()->with('success', $menu->name.' ditambahkan ke keranjang.');
    }

    public function update(Request $request, Menu $menu)
    {
        $qty = (int) $request->input('qty', 1);
        $cart = session('cart', []);

        if ($qty <= 0) {
            unset($cart[$menu->id]);
        } else {
            $cart[$menu->id] = min($qty, 50);
        }

        session(['cart' => $cart]);

        return redirect()->route('cart.index');
    }

    public function remove(Menu $menu)
    {
        $cart = session('cart', []);
        unset($cart[$menu->id]);
        session(['cart' => $cart]);

        return redirect()->route('cart.index')->with('success', 'Item dihapus dari keranjang.');
    }
}
