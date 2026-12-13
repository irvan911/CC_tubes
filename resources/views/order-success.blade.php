@extends('layouts.app')
@section('title', 'Pesanan Berhasil')
@section('content')
<section>
    <div class="container box">
        <h2 class="title">Pesanan #{{ $order->id }} Berhasil Dibuat 🎉</h2>
        <p>Terima kasih, <strong>{{ $order->customer_name }}</strong>. Pesanan Anda sudah tersimpan di database dan sedang disiapkan.</p>
        <br>
        <table>
            <tr><th>Menu</th><th>Harga</th><th>Jumlah</th><th>Subtotal</th></tr>
            @foreach($order->items as $item)
            <tr>
                <td>{{ $item->name }}</td>
                <td>Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                <td>{{ $item->qty }}</td>
                <td>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
            </tr>
            @endforeach
            <tr><td colspan="3"><strong>Total</strong></td><td><strong>Rp {{ number_format($order->total, 0, ',', '.') }}</strong></td></tr>
        </table>
        <p style="margin-top:14px">Status: <span class="status st-{{ $order->status }}">{{ $order->status }}</span>
        · Diproses oleh server: <code>{{ $order->served_by }}</code></p>
        <br><a class="btn" href="{{ route('menu') }}">Pesan Lagi</a>
    </div>
</section>
@endsection
