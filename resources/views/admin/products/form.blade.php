@extends('layouts.admin')
@section('title', ($product->exists ? 'Edit Produk' : 'Tambah Produk Baru'))
@section('header', ($product->exists ? 'Edit Produk: ' . $product->title : 'Tambah Produk Baru'))

@section('content')
<div style="margin-bottom: 1rem;">
    <a href="{{ route('admin.products') }}" class="btn btn-secondary">&larr; Kembali ke Master Data Produk</a>
</div>

<form action="{{ $product->exists ? route('admin.products.update', $product) : route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    @if($product->exists)
        @method('PUT')
    @endif

    <div class="grid-2">
        {{-- INFORMASI UTAMA --}}
        <div class="card">
            <div class="card-header">
                <div class="card-title">Informasi Utama Produk</div>
            </div>
            <div class="grid-2">
                <div class="form-group">
                    <label class="form-label">Nama Produk / Proyek *</label>
                    <input type="text" name="title" class="form-control" value="{{ old('title', $product->title) }}" required>
                </div>
                <div class="form-group">
                    <label class="form-label">URL Slug (Otomatis jika dikosongkan)</label>
                    <input type="text" name="slug" class="form-control" value="{{ old('slug', $product->slug) }}" placeholder="modern-loft-design">
                </div>
            </div>

            <div class="grid-2">
                <div class="form-group">
                    <label class="form-label">Kategori Produk</label>
                    <select name="category_id" class="form-control">
                        <option value="">-- Pilih Kategori --</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ old('category_id', $product->category_id) == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Status Publish</label>
                    <select name="status" class="form-control">
                        <option value="published" {{ old('status', $product->status) === 'published' ? 'selected' : '' }}>Published (Tampil di Publik)</option>
                        <option value="draft" {{ old('status', $product->status) === 'draft' ? 'selected' : '' }}>Draft (Disembunyikan)</option>
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Headline Besar di Halaman Detail Produk</label>
                <input type="text" name="detail_heading" class="form-control" value="{{ old('detail_heading', $product->detail_heading) }}" placeholder="Minimalist luxury in a modern loft.">
            </div>

            <div class="form-group">
                <label class="form-label">Deskripsi Singkat (Sub-headline Detail)</label>
                <textarea name="short_description" class="form-control" rows="2">{{ old('short_description', $product->short_description) }}</textarea>
            </div>

            <div class="grid-2">
                <div class="form-group">
                    <label class="form-label">Label Info 1 (Misal: Location / Material)</label>
                    <input type="text" name="location_label" class="form-control" value="{{ old('location_label', $product->location_label ?: 'Location') }}">
                </div>
                <div class="form-group">
                    <label class="form-label">Isi Info 1</label>
                    <input type="text" name="location_text" class="form-control" value="{{ old('location_text', $product->location_text) }}">
                </div>
            </div>

            <div class="grid-2">
                <div class="form-group">
                    <label class="form-label">Label Info 2 (Misal: Type of Work: / Kategori)</label>
                    <input type="text" name="work_type_label" class="form-control" value="{{ old('work_type_label', $product->work_type_label ?: 'Type of Work:') }}">
                </div>
                <div class="form-group">
                    <label class="form-label">Isi Info 2</label>
                    <input type="text" name="work_type_text" class="form-control" value="{{ old('work_type_text', $product->work_type_text) }}">
                </div>
            </div>

            <div class="grid-2">
                <div class="form-group">
                    <label class="form-label">Teks Link di Card Home</label>
                    <input type="text" name="view_link_text" class="form-control" value="{{ old('view_link_text', $product->view_link_text ?: 'View project') }}">
                </div>
                <div class="form-group">
                    <label class="form-label">Urutan Tampil</label>
                    <input type="number" name="sort_order" class="form-control" value="{{ old('sort_order', $product->sort_order ?: 1) }}">
                </div>
            </div>

            <div class="form-group">
                <label style="display:flex; align-items:center; gap:0.5rem; cursor:pointer; font-weight:600;">
                    <input type="checkbox" name="is_featured_home" value="1" {{ old('is_featured_home', $product->is_featured_home) ? 'checked' : '' }} style="width:18px; height:18px;">
                    Tampilkan Produk Ini di Section "Featured Products" Halaman Home
                </label>
            </div>
        </div>

        {{-- GAMBAR & GALERI (AUTO-WEBP) --}}
        <div class="card">
            <div class="card-header">
                <div class="card-title">Gambar & Multiple Image Upload Galeri (Auto-WebP)</div>
            </div>
            <div class="grid-2">
                <div class="form-group">
                    <label class="form-label">Foto Grid Halaman Produk</label>
                    <input type="file" name="featured_image_file" class="form-control" accept="image/*">
                    @if($product->featured_image)
                        <img src="{{ asset($product->featured_image) }}" class="img-preview" style="margin-top:6px;">
                    @endif
                </div>
                <div class="form-group">
                    <label class="form-label">Foto Card Halaman Home</label>
                    <input type="file" name="home_card_image_file" class="form-control" accept="image/*">
                    @if($product->home_card_image)
                        <img src="{{ asset($product->home_card_image) }}" class="img-preview" style="margin-top:6px;">
                    @endif
                </div>
            </div>

            <div class="grid-2">
                <div class="form-group">
                    <label class="form-label">Foto Hero Detail Produk</label>
                    <input type="file" name="hero_image_file" class="form-control" accept="image/*">
                    @if($product->hero_image)
                        <img src="{{ asset($product->hero_image) }}" class="img-preview" style="margin-top:6px;">
                    @endif
                </div>
                <div class="form-group">
                    <label class="form-label">Foto Samping Overview Detail</label>
                    <input type="file" name="overview_image_file" class="form-control" accept="image/*">
                    @if($product->overview_image)
                        <img src="{{ asset($product->overview_image) }}" class="img-preview" style="margin-top:6px;">
                    @endif
                </div>
            </div>

            <hr style="border:none; border-top:1px solid var(--border); margin:1rem 0;">
            <div class="form-group">
                <label class="form-label">Multiple Image Upload untuk Galeri Detail Produk (Bisa pilih banyak foto sekaligus)</label>
                <input type="file" name="gallery_files[]" class="form-control" accept="image/*" multiple>
                <div class="form-hint">Semua foto yang diunggah otomatis dikompresi ke format .webp.</div>
            </div>

            @php $gallery = $product->gallery_images_json ?? []; @endphp
            @if(!empty($gallery))
                <div style="font-weight:600; font-size:12px; margin-bottom:0.5rem;">Foto Galeri Saat Ini (Hapus centang untuk menghapus foto):</div>
                <div style="display:flex; flex-wrap:wrap; gap:0.75rem;">
                    @foreach($gallery as $gImg)
                    <label style="border:1px solid var(--border); padding:6px; border-radius:8px; text-align:center; background:#faf9f6;">
                        <img src="{{ asset($gImg) }}" class="img-preview" style="display:block; margin-bottom:4px;">
                        <input type="checkbox" name="existing_gallery[]" value="{{ $gImg }}" checked> Simpan
                    </label>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    <div class="grid-2">
        {{-- DESKRIPSI PANJANG RICH TEXT & SPESIFIKASI --}}
        <div class="card">
            <div class="card-header">
                <div class="card-title">Deskripsi Panjang (Rich Text HTML) & Spesifikasi</div>
            </div>
            <div class="form-group">
                <label class="form-label">Deskripsi Panjang Overview (Mendukung tag HTML &lt;h6&gt;, &lt;p&gt;, &lt;ul&gt;, &lt;li&gt;)</label>
                <textarea name="full_description" class="form-control" rows="8">{{ old('full_description', $product->full_description) }}</textarea>
            </div>

            <div style="font-weight:600; margin-bottom:0.5rem;">Spesifikasi Produk (Dimensi, Material, Finishing, dll)</div>
            <div id="specs-container">
                @php $specs = $product->specifications_json ?? []; @endphp
                @foreach($specs as $sp)
                <div class="grid-2" style="margin-bottom:0.5rem;">
                    <input type="text" name="spec_label[]" class="form-control" value="{{ $sp['label'] ?? '' }}" placeholder="Nama Spesifikasi (misal: Material)">
                    <input type="text" name="spec_value[]" class="form-control" value="{{ $sp['value'] ?? '' }}" placeholder="Nilai (misal: Solid Teak Wood)">
                </div>
                @endforeach
                <div class="grid-2" style="margin-bottom:0.5rem;">
                    <input type="text" name="spec_label[]" class="form-control" placeholder="+ Tambah Spesifikasi (misal: Dimensi)">
                    <input type="text" name="spec_value[]" class="form-control" placeholder="Nilai Spesifikasi (misal: 240 x 100 cm)">
                </div>
            </div>
            <button type="button" class="btn btn-secondary btn-sm" onclick="addSpecRow()">+ Tambah Baris Spesifikasi</button>
        </div>

        {{-- SEO META --}}
        <div class="card">
            <div class="card-header">
                <div class="card-title">SEO Ready (Meta Title & Meta Description)</div>
            </div>
            <div class="form-group">
                <label class="form-label">Meta Title (Judul di Tab Browser & Google Search)</label>
                <input type="text" name="meta_title" class="form-control" value="{{ old('meta_title', $product->meta_title) }}" placeholder="Modern Loft Design - Terrawood">
            </div>
            <div class="form-group">
                <label class="form-label">Meta Description</label>
                <textarea name="meta_description" class="form-control" rows="4">{{ old('meta_description', $product->meta_description) }}</textarea>
            </div>
            <div style="margin-top:2rem;">
                <button type="submit" class="btn btn-primary" style="width:100%; justify-content:center; padding:0.85rem;">
                    Simpan Data Produk Sekarang
                </button>
            </div>
        </div>
    </div>
</form>

@push('scripts')
<script>
function addSpecRow() {
    const c = document.getElementById('specs-container');
    const div = document.createElement('div');
    div.className = 'grid-2';
    div.style.marginBottom = '0.5rem';
    div.innerHTML = '<input type="text" name="spec_label[]" class="form-control" placeholder="Nama Spesifikasi"><input type="text" name="spec_value[]" class="form-control" placeholder="Nilai Spesifikasi">';
    c.appendChild(div);
}
</script>
@endpush
@endsection
