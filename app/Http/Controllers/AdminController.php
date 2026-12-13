<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function loginForm()
    {
        return view('admin.login');
    }

    public function login(Request $request)
    {
        $request->validate(['password' => 'required']);

        if (hash_equals((string) config('padang.admin_password'), (string) $request->input('password'))) {
            $request->session()->regenerate();
            $request->session()->put('is_admin', true);

            return redirect()->route('admin.orders');
        }

        return back()->with('error', 'Password salah.');
    }

    public function logout(Request $request)
    {
        $request->session()->forget('is_admin');

        return redirect()->route('home');
    }

    public function orders()
    {
        $orders = Order::with('items')->latest()->paginate(15);

        return view('admin.orders', compact('orders'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $data = $request->validate(['status' => 'required|in:baru,diproses,selesai']);
        $order->update($data);

        return back()->with('success', 'Status pesanan #'.$order->id.' diperbarui.');
    }
}
