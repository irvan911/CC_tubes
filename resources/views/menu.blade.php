@extends('layouts.app')
@section('title', 'Menu — RM Padang Minang Rasa')
@section('content')
<section>
    <div class="container">
        <h2 class="title">Daftar Menu</h2>
        <div class="filters">
            <a href="{{ route('menu') }}" class="{{ !$active ? 'active' : '' }}">Semua</a>
            @foreach($categories as $cat)
                <a href="{{ route('menu', ['kategori' => $cat]) }}" class="{{ $active === $cat ? 'active' : '' }}">{{ $cat }}</a>
            @endforeach
        </div>
        <div class="grid">
            @forelse($menus as $menu) @include('partials.menu-card', ['menu' => $menu])
            @empty <p>Menu belum tersedia.</p> @endforelse
        </div>
    </div>
</section>
@endsection
