@extends('layouts.app')
@section('title', 'RM Padang Minang Rasa — Beranda')
@section('content')
<div class="hero">
    <div class="container">
        <h1>Cita Rasa Minang Asli</h1>
        <p>Rendang empuk, gulai gurih, dan sambal balado yang menggugah selera. Pesan online, tanpa antre.</p>
        <a class="btn" href="{{ route('menu') }}">Lihat Menu Lengkap</a>
    </div>
</div>
<section>
    <div class="container">
        <h2 class="title">Menu Favorit</h2>
        <div class="grid">
            @foreach($featured as $menu) @include('partials.menu-card', ['menu' => $menu]) @endforeach
        </div>
    </div>
</section>
<section>
    <div class="container box">
        <h2 class="title">Tentang Kami</h2>
        <p>RM Padang Minang Rasa menyajikan masakan Minangkabau dengan bumbu rempah pilihan yang dimasak berjam-jam. Pelanggan dapat memesan lewat web ini; pesanan tersimpan di database dan langsung terlihat oleh dapur.</p>
    </div>
</section>
@endsection
