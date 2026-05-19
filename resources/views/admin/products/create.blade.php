@extends('admin.layouts.app')

@section('content')
<div class="mb-3">
    <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">← Kembali</a>
</div>

<div class="card">
    <div class="card-header">
        <h5>Tambah Produk Baru</h5>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="mb-3">
                <label class="form-label">Nama Produk</label>
                <input type="text" name="name" class="form-control" required>
            </div>
            
            <div class="mb-3">
                <label class="form-label">Kategori</label>
                <select name="category_id" class="form-control" required>
                    <option value="">Pilih Kategori</option>
                    @foreach($categories as $category)
                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>
            
            <div class="mb-3">
                <label class="form-label">Deskripsi</label>
                <textarea name="description" class="form-control" rows="4" required></textarea>
            </div>
            
            <div class="mb-3">
                <label class="form-label">Harga</label>
                <input type="number" name="price" class="form-control" step="1000" required>
            </div>
            
            <div class="mb-3">
                <label class="form-label">Gambar</label>
                <input type="file" name="image" class="form-control" accept="image/*">
            </div>
            
            <div class="mb-3 form-check">
                <input type="checkbox" name="is_available" value="1" class="form-check-input" id="is_available" checked>
                <label class="form-check-label" for="is_available">Tersedia</label>
            </div>
            
            <!-- CHECKBOX BEST SELLER -->
            <div class="mb-3 form-check">
                <input type="checkbox" name="is_bestseller" value="1" class="form-check-input" id="is_bestseller">
                <label class="form-check-label" for="is_bestseller">
                    <i class="fas fa-star text-warning"></i> Best Seller
                </label>
                <br>
                <small class="text-muted">Centang jika produk ini ingin ditampilkan di halaman Home sebagai Best Seller</small>
            </div>
            
            <button type="submit" class="btn btn-primary">Simpan</button>
        </form>
    </div>
</div>
@endsection