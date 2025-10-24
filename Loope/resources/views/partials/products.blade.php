@forelse($products as $product)
    <x-product-card :product="$product" />
@empty
    <div class="col-span-full text-center py-12 text-gray-500">
        Tidak ada produk ditemukan.
    </div>
@endforelse
