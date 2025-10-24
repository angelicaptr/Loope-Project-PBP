@props(['product'])
@vite('resources/css/product-card.css')

<div class="product-card">
    <div class="product-image">
        @if($product->image)
            <img src="{{ asset('storage/' . $product->image) }}" alt="Produk">
        @else
            <div class="no-image">
                <p>{{ $product->category->name }}</p>
            </div>
        @endif
        <div class="category-badge">
            {{ $product->category->name }}
        </div>
    </div>

    <div class="product-info">
        <h3>{{ $product->name }}</h3>
        <p class="price">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
        <p class="stock">
            Stok:
            <span class="{{ $product->stock > 0 ? 'available' : 'unavailable' }}">
                {{ $product->stock > 0 ? $product->stock : 'Habis' }}
            </span>
        </p>

        <div class="product-actions">
            <a href="{{ route('products.show', $product) }}" class="btn btn-detail">Lihat Detail</a>

            @auth
                @if($product->stock > 0)
                    <form method="POST" action="{{ route('cart.store') }}">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                        <input type="hidden" name="qty" value="1">
                        <button type="submit" class="btn btn-add">Tambah ke Keranjang</button>
                    </form>
                @else
                    <p class="out-of-stock">Stok Habis</p>
                @endif
            @else
                <a href="{{ route('login') }}" class="btn btn-login">Login untuk Membeli</a>
            @endauth
        </div>
    </div>
</div>
