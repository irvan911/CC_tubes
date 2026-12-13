@extends('layouts.app')
@section('title', 'Admin — Daftar Pesanan')
@section('content')
<section>
    <div class="container">
        <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap">
            <h2 class="title">Daftar Pesanan</h2>
            <form method="POST" action="{{ route('admin.logout') }}">@csrf <button class="btn btn-sm btn-outline">Keluar</button></form>
        </div>
        <table>
            <tr><th>#</th><th>Pelanggan</th><th>Item</th><th>Total</th><th>Server</th><th>Status</th><th>Waktu</th></tr>
            @forelse($orders as $o)
            <tr>
                <td>{{ $o->id }}</td>
                <td>{{ $o->customer_name }}<br><small>{{ $o->phone }}{{ $o->table_number ? ' · Meja '.$o->table_number : '' }}</small></td>
                <td>@foreach($o->items as $i){{ $i->qty }}× {{ $i->name }}<br>@endforeach</td>
                <td>Rp {{ number_format($o->total, 0, ',', '.') }}</td>
                <td><code>{{ $o->served_by }}</code></td>
                <td>
                    <form method="POST" action="{{ route('admin.status', $o) }}">
                        @csrf
                        <select name="status" onchange="this.form.submit()">
                            @foreach(['baru','diproses','selesai'] as $s)
                                <option value="{{ $s }}" @selected($o->status === $s)>{{ $s }}</option>
                            @endforeach
                        </select>
                    </form>
                </td>
                <td>{{ $o->created_at->format('d/m/Y H:i') }}</td>
            </tr>
            @empty
            <tr><td colspan="7">Belum ada pesanan.</td></tr>
            @endforelse
        </table>
        <div style="margin-top:16px">@if($orders->previousPageUrl())<a class="btn btn-sm btn-outline" href="{{ $orders->previousPageUrl() }}">← Sebelumnya</a>@endif
        @if($orders->nextPageUrl())<a class="btn btn-sm btn-outline" href="{{ $orders->nextPageUrl() }}">Berikutnya →</a>@endif</div>
    </div>
</section>
@endsection
