<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Tambah Produk</title>
    @vite(['resources/css/admin-product.css'])
    <!-- <link rel="stylesheet" href="{{ asset('css/admin-product.css') }}"> -->

</head>
<body>
    <div class="container">
        <h1>Tambah Produk Baru</h1>
        @if ($errors->any())
        <div class="error">
            <strong>Ada error:</strong>
            <ul>
            @foreach ($errors->all() as $e)
                <li>{{ $e }}</li>
            @endforeach
            </ul>
        </div>
        @endif

        <form id="product-form" method="POST" action="{{ route('admin.products.store') }}" enctype="multipart/form-data">
        @csrf

        <label for="name">Nama Produk *</label>
        <input type="text" id="name" name="name" required>

        <label for="category_id">Kategori *</label>
        <select id="category_id" name="category_id" required>
            <option value="">Pilih Kategori</option>
            @foreach($categories as $category)
            <option value="{{ $category->id }}">{{ $category->name }}</option>
            @endforeach
        </select>

        <label for="price">Harga *</label>
        <input type="number" id="price" name="price" step="1000" required>

        <label for="stock">Stok *</label>
        <input type="number" id="stock" name="stock" required>

        <label for="image">Gambar Produk</label>
        <input type="file" id="image" name="image" accept="image/*">
        <img id="preview" class="preview" style="display:none;">

        <label style="margin-top:16px;">
            <input type="checkbox" name="is_active" value="1" checked> Aktif
        </label>

        <div class="actions">
            <button type="submit">Simpan Produk</button>
            <a href="{{ route('admin.products.index') }}">Batal</a>
        </div>
        </form>
    </div>

    <script>
        // Preview gambar sebelum upload
        const imageInput = document.getElementById('image');
        const preview = document.getElementById('preview');

        imageInput.addEventListener('change', function() {
        const file = this.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
            preview.src = e.target.result;
            preview.style.display = 'block';
            };
            reader.readAsDataURL(file);
        } else {
            preview.style.display = 'none';
        }
        });
    </script>
</body>
</html>
