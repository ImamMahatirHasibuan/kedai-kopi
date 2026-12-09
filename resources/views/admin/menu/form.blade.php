@extends('layouts.admin')
@section('title', $item->exists ? 'Edit Menu' : 'Tambah Menu')
@section('content')

<div style="margin-bottom:20px;">
    <a href="{{ route('admin.menu') }}" style="font-size:13px;color:var(--text-lt);">← Kembali ke Menu</a>
</div>

<div class="admin-form-card">
    <form method="POST" action="{{ $item->exists ? route('admin.menu.update', $item) : route('admin.menu.store') }}" enctype="multipart/form-data">
        @csrf
        @if($item->exists) @method('PUT') @endif

        <div class="form-grid">
            <!-- Nama -->
            <div class="form-group">
                <label>Nama Menu *</label>
                <input type="text" name="name" value="{{ old('name', $item->name) }}" placeholder="Cappuccino" required>
                @error('name')<div style="color:#DC2626;font-size:11px;margin-top:4px;">{{ $message }}</div>@enderror
            </div>
            <!-- Kategori -->
            <div class="form-group">
                <label>Kategori *</label>
                <select name="category" required>
                    <option value="">Pilih kategori...</option>
                    @foreach(['coffee'=>'☕ Coffee','noncoffee'=>'🍵 Non Coffee','snack'=>'🍟 Snack','dessert'=>'🍰 Dessert'] as $val => $label)
                        <option value="{{ $val }}" {{ old('category', $item->category) == $val ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <!-- Harga -->
            <div class="form-group">
                <label>Harga (Rp) *</label>
                <input type="number" name="price" value="{{ old('price', $item->price) }}" placeholder="28000" min="0" required>
            </div>
            <!-- Harga Asli -->
            <div class="form-group">
                <label>Harga Asli / Coret (Rp)</label>
                <input type="number" name="original_price" value="{{ old('original_price', $item->original_price) }}" placeholder="35000 (opsional)" min="0">
            </div>
            <!-- Rating -->
            <div class="form-group">
                <label>Rating (0–5)</label>
                <input type="number" name="rating" value="{{ old('rating', $item->rating ?? 4.5) }}" step="0.1" min="0" max="5" placeholder="4.8">
            </div>
            <!-- Sort Order -->
            <div class="form-group">
                <label>Urutan Tampil</label>
                <input type="number" name="sort_order" value="{{ old('sort_order', $item->sort_order ?? 0) }}" min="0">
            </div>
            <!-- Image URL -->
            <div class="form-group form-span2">
                <label>URL Gambar (eksternal)</label>
                <input type="url" name="image_url" value="{{ old('image_url', $item->getRawOriginal('image_url')) }}" placeholder="https://images.unsplash.com/...">
                <div style="font-size:11px;color:var(--text-lt);margin-top:4px;">Atau upload file di bawah</div>
            </div>
            <!-- Upload Image -->
            <div class="form-group form-span2">
                <label>Upload Gambar (opsional)</label>
                <input type="file" name="image" accept="image/*">
                @if($item->exists && $item->image)
                    <div style="margin-top:8px;display:flex;align-items:center;gap:8px;">
                        <img src="{{ $item->image_url }}" style="width:60px;height:60px;object-fit:cover;border-radius:8px;">
                        <span style="font-size:12px;color:var(--text-lt);">Gambar saat ini</span>
                    </div>
                @endif
            </div>
            <!-- Deskripsi -->
            <div class="form-group form-span2">
                <label>Deskripsi</label>
                <textarea name="description" placeholder="Deskripsi singkat menu...">{{ old('description', $item->description) }}</textarea>
            </div>
            <!-- Toggles -->
            <div class="form-group">
                <label>Tersedia / Aktif</label>
                <label class="toggle" style="margin-top:4px;">
                    <input type="checkbox" name="is_available" value="1" {{ old('is_available', $item->is_available ?? true) ? 'checked' : '' }}>
                    <span class="toggle-slider"></span>
                    <span style="font-size:13px;color:var(--text-md);">Tampilkan di menu</span>
                </label>
            </div>
            <div class="form-group">
                <label>Featured / Menu Favorit</label>
                <label class="toggle" style="margin-top:4px;">
                    <input type="checkbox" name="is_featured" value="1" {{ old('is_featured', $item->is_featured ?? false) ? 'checked' : '' }}>
                    <span class="toggle-slider"></span>
                    <span style="font-size:13px;color:var(--text-md);">Tampilkan di halaman utama</span>
                </label>
            </div>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn-sm btn-orange" style="padding:10px 24px;font-size:14px;">
                {{ $item->exists ? '💾 Simpan Perubahan' : '+ Tambah Menu' }}
            </button>
            <a href="{{ route('admin.menu') }}" class="btn-sm btn-outline-sm" style="padding:10px 20px;font-size:14px;">Batal</a>
        </div>
    </form>
</div>
@endsection
