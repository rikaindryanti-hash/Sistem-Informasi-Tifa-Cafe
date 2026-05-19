@extends('admin.layouts.app')

@section('content')
<div class="mb-3">
    <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">← Kembali</a>
</div>

<div class="card">
    <div class="card-header">
        <h5>Edit Produk: {{ $product->name }}</h5>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label class="form-label">Nama Produk</label>
                <input type="text" name="name" value="{{ old('name', $product->name) }}" class="form-control" required>
            </div>
            
            <div class="mb-3">
                <label class="form-label">Kategori</label>
                <select name="category_id" class="form-control" required>
                    <option value="">Pilih Kategori</option>
                    @foreach($categories as $category)
                    <option value="{{ $category->id }}" {{ $product->category_id == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                    @endforeach
                </select>
            </div>
            
            <div class="mb-3">
                <label class="form-label">Deskripsi</label>
                <textarea name="description" class="form-control" rows="4" required>{{ old('description', $product->description) }}</textarea>
            </div>
            
            <div class="mb-3">
                <label class="form-label">Harga</label>
                <input type="number" name="price" value="{{ old('price', $product->price) }}" class="form-control" step="1000" required>
            </div>
            
            <div class="mb-3">
                <label class="form-label">Gambar Saat Ini</label>
                @if($product->image)
                    <div class="mb-2">
                        <img src="{{ asset('storage/' . $product->image) }}" width="100" class="img-thumbnail">
                    </div>
                @endif
                <input type="file" name="image" class="form-control" accept="image/*">
                <small class="text-muted">Kosongkan jika tidak ingin mengubah gambar</small>
            </div>
            
            <div class="mb-3 form-check">
                <input type="checkbox" name="is_available" value="1" class="form-check-input" id="is_available" {{ $product->is_available ? 'checked' : '' }}>
                <label class="form-check-label" for="is_available">Tersedia</label>
            </div>
            
            <!-- CHECKBOX BEST SELLER -->
            <div class="mb-3 form-check">
                <input type="checkbox" name="is_bestseller" value="1" class="form-check-input" id="is_bestseller" {{ $product->is_bestseller ? 'checked' : '' }}>
                <label class="form-check-label" for="is_bestseller">
                    <i class="fas fa-star text-warning"></i> Best Seller
                </label>
                <br>
                <small class="text-muted">Centang jika produk ini ingin ditampilkan di halaman Home sebagai Best Seller</small>
            </div>
            
            <button type="submit" class="btn btn-primary">Update</button>
        </form>
    </div>
</div>
@endsection