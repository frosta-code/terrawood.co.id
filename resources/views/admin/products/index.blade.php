@extends('layouts.admin')
@section('title', 'Master Data Produk (Our Product)')
@section('header', 'Master Data Produk & Halaman Our Product')

@section('content')
<div class="grid-2">
    {{-- KATEGORI PRODUK --}}
    <div class="card">
        <div class="card-header">
            <div class="card-title">Kategori Produk / Proyek</div>
        </div>
        <form action="{{ route('admin.categories.store') }}" method="POST" style="display:flex; gap:0.5rem; margin-bottom:1rem;">
            @csrf
            <input type="text" name="name" class="form-control" placeholder="Nama Kategori Baru (misal: Furniture, Residencial)" required>
            <button type="submit" class="btn btn-primary">+ Tambah</button>
        </form>
        <table>
            <thead>
                <tr>
                    <th>Nama Kategori</th>
                    <th>Slug</th>
                    <th>Jumlah Produk</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($categories as $cat)
                <tr>
                    <td><strong>{{ $cat->name }}</strong></td>
                    <td><code>{{ $cat->slug }}</code></td>
                    <td>{{ $cat->products()->count() }}</td>
                    <td>
                        <form action="{{ route('admin.categories.delete', $cat) }}" method="POST" onsubmit="return confirm('Hapus kategori ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{-- HEADER HALAMAN OUR PRODUCT --}}
    @if($page)
    @php $pContent = $page->content_json ?? []; @endphp
    <div class="card">
        <div class="card-header">
            <div class="card-title">Teks Header Halaman "Our Product"</div>
        </div>
        <form action="{{ route('admin.seo.update', $page) }}" method="POST">
            @csrf
            @method('PUT')
            <input type="hidden" name="title" value="{{ $page->title }}">
            <input type="hidden" name="slug" value="{{ $page->slug }}">
            <input type="hidden" name="meta_title" value="{{ $page->meta_title }}">
            <input type="hidden" name="meta_description" value="{{ $page->meta_description }}">
            <input type="hidden" name="navbar_variant" value="{{ $page->navbar_variant }}">
            <input type="hidden" name="footer_variant" value="{{ $page->footer_variant }}">
            <div class="form-group">
                <label class="form-label">Headline Utama Halaman Produk</label>
                <input type="text" name="content[hero_heading]" class="form-control" value="{{ $pContent['hero_heading'] ?? '' }}">
            </div>
            <div class="form-group">
                <label class="form-label">Sub-teks Deskripsi Halaman Produk</label>
                <textarea name="content[hero_description]" class="form-control" rows="2">{{ $pContent['hero_description'] ?? '' }}</textarea>
            </div>
            <button type="submit" class="btn btn-primary">Simpan Teks Halaman Produk</button>
        </form>
    </div>
    @endif
</div>

<div class="card">
    <div class="card-header">
        <div>
            <div class="card-title">Daftar Master Data Produk</div>
            <div class="form-hint">Klik "+ Tambah Produk Baru" atau "Edit" untuk mengatur galeri foto, spesifikasi, status Draft/Published, dan SEO.</div>
        </div>
        <a href="{{ route('admin.products.create') }}" class="btn btn-primary">+ Tambah Produk Baru</a>
    </div>
    <table>
        <thead>
            <tr>
                <th>Foto</th>
                <th>Nama Produk & Slug</th>
                <th>Kategori / Tipe</th>
                <th>Lokasi / Info</th>
                <th>Tampil di Home</th>
                <th>Status Publish</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($products as $prod)
            <tr>
                <td>
                    <img src="{{ asset($prod->featured_image ?: $prod->home_card_image) }}" class="img-preview" alt="{{ $prod->title }}">
                </td>
                <td>
                    <strong>{{ $prod->title }}</strong><br>
                    <a href="{{ url('/projects/' . $prod->slug) }}" target="_blank" style="font-size:12px; color:var(--accent);">/projects/{{ $prod->slug }} &nearr;</a>
                </td>
                <td>{{ $prod->work_type_text ?: ($prod->category->name ?? '-') }}</td>
                <td>{{ $prod->location_text }}</td>
                <td>
                    @if($prod->is_featured_home)
                        <span class="badge badge-success">Ya (Home)</span>
                    @else
                        <span class="badge badge-dark">Tidak</span>
                    @endif
                </td>
                <td>
                    @if($prod->status === 'published')
                        <span class="badge badge-success">Published</span>
                    @else
                        <span class="badge badge-warning">Draft</span>
                    @endif
                </td>
                <td style="white-space:nowrap;">
                    <a href="{{ route('admin.products.edit', $prod) }}" class="btn btn-secondary btn-sm">Edit Detail & Galeri</a>
                    <form action="{{ route('admin.products.delete', $prod) }}" method="POST" style="display:inline;" onsubmit="return confirm('Hapus produk ini secara permanen?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
