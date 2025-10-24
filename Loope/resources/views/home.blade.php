<x-app-layout title="Beranda">
    <!-- Hero Section -->
    <div class="relative bg-gradient-to-br from-pink-100 via-pink-50 to-purple-50 overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid lg:grid-cols-2 gap-12 items-center py-16 lg:py-20">
                <div class="lg:col-span-1">
                    <img src="{{ asset('image/Rajutan.png') }}" alt="Rajutan" class="w-full rounded-2xl">
                </div>
                <div class="lg:pl-8">
                    <h1 class="text-4xl lg:text-5xl font-bold text-pink-500 mb-6">
                        Gunakan Rajutan <br><span class="text-pink-400">Terbaik Kami</span>
                    </h1>
                    <p class="text-lg text-gray-600 mb-8">
                        Rajutan handmade berkualitas tinggi untuk tas, pakaian, dan aksesoris.
                    </p>

                    @auth
                        <div class="flex flex-col sm:flex-row gap-4">
                            <a href="{{ route('products.index') }}"
                               class="px-8 py-3 bg-pink-500 text-white rounded-full font-semibold hover:bg-pink-600 transition">
                                Lihat Produk
                            </a>
                            <a href="{{ route('cart.index') }}"
                               class="px-8 py-3 border-2 border-pink-300 text-pink-600 rounded-full font-semibold hover:bg-pink-50 transition">
                                Keranjang Belanja
                            </a>
                        </div>
                    @else
                        <div class="flex flex-col sm:flex-row gap-4">
                            <a href="#products"
                               class="px-8 py-3 bg-pink-500 text-white rounded-full font-semibold hover:bg-pink-600 transition">
                                Belanja Sekarang
                            </a>
                            <a href="{{ route('register') }}"
                               class="px-8 py-3 border-2 border-pink-300 text-pink-600 rounded-full font-semibold hover:bg-pink-50 transition">
                                Daftar
                            </a>
                        </div>
                    @endauth
                </div>
            </div>
        </div>
    </div>

    <!-- Produk Section -->
    <div class="py-12" id="products">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-3xl lg:text-4xl font-bold text-gray-800 mb-4">
                    Produk <span class="text-pink-500">Rajutan Pilihan</span>
                </h2>
                <p class="text-gray-600 max-w-2xl mx-auto">
                    Jelajahi koleksi produk populer dan temukan rilisan terbaru yang siap melengkapi gaya Anda.
                </p>
            </div>

            <!-- Produk Populer -->
            <div class="mb-16">
                <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between mb-6">
                    <h3 class="text-2xl font-semibold text-gray-800">Produk Populer</h3>
                    <p class="text-sm text-gray-500">Dipilih dari produk dengan penjualan dan minat tertinggi.</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                    @forelse($popularProducts as $product)
                        <x-product-card :product="$product" />
                    @empty
                        <div class="col-span-full text-center p-12 bg-white/80 rounded-2xl border border-pink-100">
                            <p class="text-gray-500">Belum ada produk populer.</p>
                        </div>
                    @endforelse
                </div>

                @if($popularProducts->isNotEmpty())
                    <div class="mt-8 flex justify-center">
                        <a href="{{ route('products.index') }}"
                           class="inline-flex items-center px-6 py-2 bg-pink-500 text-white font-semibold rounded-full shadow-lg hover:bg-pink-600 transition">
                            Lihat Produk Lainnya
                        </a>
                    </div>
                @endif
            </div>

            <!-- Produk Terbaru -->
            <div>
                <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between mb-6">
                    <h3 class="text-2xl font-semibold text-gray-800">Produk Terbaru</h3>
                    <p class="text-sm text-gray-500">Update terbaru dari katalog kami.</p>
                </div>

                <!-- Search Form (AJAX) -->
                <div class="bg-white/80 backdrop-blur-sm shadow-lg rounded-2xl mb-8 border border-pink-100">
                    <div class="p-6">
                        <form id="latestSearchForm" class="flex flex-col md:flex-row gap-4">
                            <div class="flex-1">
                                <input id="latestSearchInput" type="text" name="search" value="{{ request('search') }}"
                                       placeholder="Cari produk rajutan..."
                                       class="w-full rounded-xl border-pink-200 shadow-sm focus:border-pink-400 focus:ring-pink-300 bg-pink-50/50">
                            </div>
                            <div class="md:w-48">
                                <select id="latestCategorySelect" name="category_id"
                                        class="w-full rounded-xl border-pink-200 shadow-sm focus:border-pink-400 focus:ring-pink-300 bg-pink-50/50">
                                    <option value="">Semua Kategori</option>
                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Grid Produk -->
                <div id="latestProductGrid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                    @forelse($latestProducts as $product)
                        <x-product-card :product="$product" />
                    @empty
                        <div class="col-span-full text-center p-12 bg-white/80 rounded-2xl border border-pink-100">
                            <p class="text-gray-500">Tidak ada produk terbaru ditemukan.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <!-- AJAX Search Script -->
    <script>
        const latestSearchInput = document.getElementById('latestSearchInput');
        const latestCategorySelect = document.getElementById('latestCategorySelect');
        const latestProductGrid = document.getElementById('latestProductGrid');
        let latestTimer;

        function fetchLatestProducts() {
            const query = latestSearchInput.value;
            const category = latestCategorySelect.value;

            latestProductGrid.innerHTML = `
                <div class='col-span-full text-center text-pink-500 font-medium p-8'>
                    Memuat produk...
                </div>`;

            fetch(`/products/search?search=${encodeURIComponent(query)}&category_id=${encodeURIComponent(category)}`)
                .then(res => res.json())
                .then(data => {
                    latestProductGrid.innerHTML = data.html || "<p class='text-center text-gray-500 col-span-full p-6'>Tidak ada hasil ditemukan.</p>";
                })
                .catch(() => {
                    latestProductGrid.innerHTML = "<p class='text-center text-red-500 col-span-full p-6'>Gagal memuat data.</p>";
                });
        }

        latestSearchInput.addEventListener('input', () => {
            clearTimeout(latestTimer);
            latestTimer = setTimeout(fetchLatestProducts, 400);
        });

        latestCategorySelect.addEventListener('change', fetchLatestProducts);
    </script>
</x-app-layout>
