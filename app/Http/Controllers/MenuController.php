<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    public function home()
    {
        $featured = Menu::where('is_available', true)
            ->whereIn('name', ['Rendang Daging', 'Ayam Pop', 'Dendeng Balado', 'Gulai Ikan', 'Sate Padang', 'Teh Talua'])
            ->get();

        return view('home', compact('featured'));
    }

    public function index(Request $request)
    {
        $categories = Menu::where('is_available', true)->distinct()->orderBy('category')->pluck('category');
        $active = $request->query('kategori');

        $menus = Menu::where('is_available', true)
            ->when($active, fn ($q) => $q->where('category', $active))
            ->orderBy('category')->orderBy('name')
            ->get();

        return view('menu', compact('menus', 'categories', 'active'));
    }
}
