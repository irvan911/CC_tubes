@extends('layouts.app')
@section('title', 'Keranjang — RM Padang Minang Rasa')
@section('content')
<section>
    <div class="container">
        <h2 class="title">Keranjang Pesanan</h2>
        @if($items->isEmpty())
            <div class="box">Keranjang masih kosong. <a href="{{ route('menu') }}">Pilih menu dulu →</a></div>
        @else
        <div class="two-col">
            <div>
                <table>
                    <tr><th>Menu</th><th>Harga</th><th>Jumlah</th><th>Subtotal</th><th></th></tr>
                    @foreach($items as $it)
                    <tr>
                        <td>{{ $it['menu']->emoji }} {{ $it['menu']->name }}</td>
                        <td>Rp {{ number_format($it['menu']->price, 0, ',', '.') }}</td>
                        <td>
                            <form class="inline" method="POST" action="{{ route('cart.update', $it['menu']) }}">
                                @csrf
                                <input class="qty" type="number" name="qty" min="0" max="50" value="{{ $it['qty'] }}" onchange="this.form.submit()">
                            </form>
                        </td>
                        <td>Rp {{ number_format($it['subtotal'], 0, ',', '.') }}</td>
                        <td>
                            <form class="inline" method="POST" action="{{ route('cart.remove', $it['menu']) }}">
                                @csrf <button class="btn btn-sm btn-outline" type="submit">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                    <tr><td colspan="3"><strong>Total</strong></td><td colspan="2"><strong>Rp {{ number_format($total, 0, ',', '.') }}</strong></td></tr>
                </table>
            </div>
            <div class="box">
                <h3>Data Pemesan</h3>
                <form method="POST" action="{{ route('order.store') }}">
                    @csrf
                    <label>Nama</label>
                    <input name="customer_name" value="{{ old('customer_name') }}" required>
                    @error('customer_name')<div class="err-text">{{ $message }}</div>@enderror
                    <label>No. HP</label>
                    <input name="phone" value="{{ old('phone') }}" required>
                    @error('phone')<div class="err-text">{{ $message }}</div>@enderror
                    <label>Nomor Meja (opsional)</label>
                    <input name="table_number" value="{{ old('table_number') }}">
                    <label>Catatan (opsional)</label>
                    <textarea name="note" rows="3">{{ old('note') }}</textarea>
                    <br><br>
                    <button class="btn btn-red" type="submit">Pesan Sekarang</button>
                </form>
            </div>
        </div>
        @endif
    </div>
</section>
@endsection
