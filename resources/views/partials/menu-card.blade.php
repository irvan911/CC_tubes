<div class="card">
    <div class="emoji">{{ $menu->emoji }}</div>
    <h3>{{ $menu->name }}</h3>
    <div><span class="tag">{{ $menu->category }}</span></div>
    <p class="desc">{{ $menu->description }}</p>
    <div class="price">Rp {{ number_format($menu->price, 0, ',', '.') }}</div>
    <form method="POST" action="{{ route('cart.add', $menu) }}">
        @csrf
        <button class="btn btn-red btn-sm" type="submit">+ Tambah ke Keranjang</button>
    </form>
</div>
