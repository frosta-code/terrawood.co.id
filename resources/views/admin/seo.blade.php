@extends('layouts.admin')
@section('title', 'SEO Ready & Dynamic Slug Manager')
@section('header', 'SEO Ready: Meta Title, Meta Description & Custom URL Slug')

@section('content')
<div class="card">
    <div class="card-header">
        <div>
            <div class="card-title">Pengaturan SEO & URL/Slug untuk 5 Halaman Utama</div>
            <div class="form-hint">Setiap halaman dilengkapi input Meta Title, Meta Description, OG Image (otomatis dikonversi ke .webp), dan pengubahan URL/Slug secara real-time.</div>
        </div>
    </div>

    @foreach($pages as $p)
    <form action="{{ route('admin.seo.update', $p) }}" method="POST" enctype="multipart/form-data" style="border:1px solid var(--border); border-radius:10px; padding:1.25rem; margin-bottom:1.25rem; background:#faf9f6;">
        @csrf
        @method('PUT')
        <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:1rem;">
            <div>
                <span class="badge badge-dark">{{ strtoupper($p->page_key) }}</span>
                <strong style="font-size:1.05rem; margin-left:8px;">Halaman {{ $p->title }}</strong>
            </div>
            <a href="{{ url($p->slug === '/' ? '/' : '/' . $p->slug) }}" target="_blank" style="font-size:12px; color:var(--accent); font-weight:600;">
                Buka URL: {{ url($p->slug === '/' ? '/' : '/' . $p->slug) }} &nearr;
            </a>
        </div>

        <div class="grid-3">
            <div class="form-group">
                <label class="form-label">Nama Halaman Internal</label>
                <input type="text" name="title" class="form-control" value="{{ $p->title }}" required>
            </div>
            <div class="form-group">
                <label class="form-label">Custom URL / Slug Halaman</label>
                <input type="text" name="slug" class="form-control" value="{{ $p->slug }}" {{ $p->page_key === 'home' ? 'readonly' : '' }} required>
            </div>
            <div class="form-group">
                <label class="form-label">Meta Title (SEO Title)</label>
                <input type="text" name="meta_title" class="form-control" value="{{ $p->meta_title }}">
            </div>
        </div>

        <div class="grid-3">
            <div class="form-group" style="grid-column: span 2;">
                <label class="form-label">Meta Description (SEO Description)</label>
                <textarea name="meta_description" class="form-control" rows="2">{{ $p->meta_description }}</textarea>
            </div>
            <div class="form-group">
                <label class="form-label">OpenGraph / Share Image (Auto-WebP)</label>
                <input type="file" name="og_image_file" class="form-control" accept="image/*">
            </div>
        </div>

        <div class="grid-3">
            <div class="form-group">
                <label class="form-label">Varian Warna Navbar</label>
                <select name="navbar_variant" class="form-control">
                    <option value="base" {{ $p->navbar_variant === 'base' ? 'selected' : '' }}>Base (Teks Putih untuk Hero Gelap)</option>
                    <option value="bg-light" {{ $p->navbar_variant === 'bg-light' ? 'selected' : '' }}>Light (Teks Gelap untuk Background Terang)</option>
                </select>
            </div>
            <div class="form-group">
                <label class="form-label">Varian Efek Footer</label>
                <select name="footer_variant" class="form-control">
                    <option value="base" {{ $p->footer_variant === 'base' ? 'selected' : '' }}>Base (Sticky Reveal Footer)</option>
                    <option value="no-sticky" {{ $p->footer_variant === 'no-sticky' ? 'selected' : '' }}>No-Sticky (Normal Footer)</option>
                </select>
            </div>
            <div class="form-group" style="display:flex; align-items:flex-end;">
                <button type="submit" class="btn btn-primary" style="width:100%; justify-content:center;">Simpan SEO & Slug Halaman {{ $p->title }}</button>
            </div>
        </div>
    </form>
    @endforeach
</div>
@endsection
