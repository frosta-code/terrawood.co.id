@extends('layouts.admin')
@section('title', 'Home Page Builder & Section Manager')
@section('header', 'Home Page Section Manager (Real-Time CMS)')

@section('content')
{{-- SECTION VISIBILITY & DRAG-AND-DROP ORDER BAR --}}
<div class="card">
    <div class="card-header">
        <div>
            <div class="card-title">Urutan & Section Visibility Toggles (Halaman Home)</div>
            <div class="form-hint">Tarik (Drag & Drop) baris untuk mengubah urutan kemunculan blok di Halaman Home, atau matikan Switch jika belum memiliki data.</div>
        </div>
        <span id="reorder-home-badge" class="badge badge-success" style="display:none;">Urutan Tersimpan!</span>
    </div>
    <table>
        <thead>
            <tr>
                <th style="width:40px;"></th>
                <th>No. Label</th>
                <th>Nama Blok Section</th>
                <th>Headline Saat Ini</th>
                <th>Switch Visibilitas (Aktif/Nonaktif)</th>
            </tr>
        </thead>
        <tbody id="home-sections-sortable">
            @foreach($orderedSections as $sec)
            <tr data-id="{{ $sec->id }}">
                <td class="drag-handle" title="Tarik untuk mengubah urutan">&#9776;</td>
                <td><span class="badge badge-dark">{{ $sec->section_number }}</span></td>
                <td><strong>{{ $sec->section_label }}</strong> <span style="color:var(--muted); font-size:12px;">({{ $sec->section_key }})</span></td>
                <td>{{ \Illuminate\Support\Str::limit(strip_tags($sec->title), 60) }}</td>
                <td>
                    <form action="{{ route('admin.home.sections.toggle', $sec) }}" method="POST" style="display:inline;">
                        @csrf
                        <label class="switch">
                            <input type="checkbox" onchange="this.form.submit()" {{ $sec->is_visible ? 'checked' : '' }}>
                            <span class="slider"></span>
                        </label>
                    </form>
                    <span style="font-size:12px; margin-left:6px; color:{{ $sec->is_visible ? 'var(--success)' : 'var(--muted)' }};">
                        {{ $sec->is_visible ? 'Aktif di Publik' : 'Disembunyikan' }}
                    </span>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

{{-- 00. MODUL HERO SECTION --}}
@if(isset($sections['hero']))
@php $hero = $sections['hero']; @endphp
<div class="card">
    <div class="card-header">
        <div class="card-title">Modul Hero Section</div>
        <span class="badge {{ $hero->is_visible ? 'badge-success' : 'badge-warning' }}">{{ $hero->is_visible ? 'Visible' : 'Hidden' }}</span>
    </div>
    <form action="{{ route('admin.home.sections.update', $hero) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <input type="hidden" name="section_number" value="{{ $hero->section_number }}">
        <input type="hidden" name="section_label" value="{{ $hero->section_label }}">
        <div class="grid-2">
            <div class="form-group">
                <label class="form-label">Main Headline (Teks Utama Besar)</label>
                <input type="text" name="title" class="form-control" value="{{ $hero->title }}" required>
            </div>
            <div class="form-group">
                <label class="form-label">Background / Hero Image (Auto-WebP)</label>
                <input type="file" name="image_1_file" class="form-control" accept="image/*">
                @if($hero->image_1)
                    <div style="margin-top:6px; display:flex; align-items:center; gap:10px;">
                        <img src="{{ asset($hero->image_1) }}" class="img-preview" alt="Hero BG">
                        <span class="form-hint">{{ $hero->image_1 }}</span>
                    </div>
                @endif
            </div>
        </div>
        <div class="form-group">
            <label class="form-label">Sub-headline (Deskripsi Hero)</label>
            <textarea name="description" class="form-control">{{ $hero->description }}</textarea>
        </div>
        <div class="grid-3">
            <div class="form-group">
                <label class="form-label">Teks Tombol Konsultasi</label>
                <input type="text" name="button_text" class="form-control" value="{{ $hero->button_text }}">
            </div>
            <div class="form-group">
                <label class="form-label">URL Tombol Konsultasi</label>
                <input type="text" name="button_url" class="form-control" value="{{ $hero->button_url }}">
            </div>
            <div class="form-group" style="display:flex; align-items:center; gap:0.75rem; padding-top:1.4rem;">
                <label class="switch">
                    <input type="checkbox" name="is_visible" value="1" {{ $hero->is_visible ? 'checked' : '' }}>
                    <span class="slider"></span>
                </label>
                <span>Tampilkan Hero Section</span>
            </div>
        </div>
        <button type="submit" class="btn btn-primary">Simpan Hero Section</button>
    </form>

    <hr style="border:none; border-top:1px solid var(--border); margin:1.5rem 0;">
    <div style="font-weight:600; margin-bottom:0.75rem;">CRUD Angka Statistik di Bawah Hero (Contoh: 250 Projects Complete, 90 Satisfied Clients, 150 Expert Team)</div>
    
    {{-- BULK UPDATE FORM FOR HERO STATS --}}
    <form action="{{ route('admin.hero-stats.bulk-update') }}" method="POST">
        @csrf
        <table>
            <thead>
                <tr>
                    <th style="width:160px;">Angka</th>
                    <th>Label Statistik</th>
                    <th style="width:90px;">Urutan</th>
                    <th style="width:70px; text-align:center;">Aktif</th>
                    <th style="width:90px; text-align:center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($heroStats as $st)
                <tr>
                    <td><input type="text" name="stats[{{ $st->id }}][stat_number]" value="{{ $st->stat_number }}" class="form-control" required></td>
                    <td><input type="text" name="stats[{{ $st->id }}][stat_label]" value="{{ $st->stat_label }}" class="form-control" required></td>
                    <td><input type="number" name="stats[{{ $st->id }}][sort_order]" value="{{ $st->sort_order }}" class="form-control"></td>
                    <td style="text-align:center;">
                        <input type="checkbox" name="stats[{{ $st->id }}][is_active]" value="1" {{ $st->is_active ? 'checked' : '' }}>
                    </td>
                    <td style="text-align:center; white-space:nowrap;">
                        <button type="submit" form="delete-hero-{{ $st->id }}" class="btn btn-danger btn-sm">Hapus</button>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        <div style="margin-top:1rem; display:flex; justify-content:flex-end;">
            <button type="submit" class="btn btn-primary">Simpan Semua Angka Statistik (Bulk Update)</button>
        </div>
    </form>

    {{-- HIDDEN DELETE FORMS FOR HERO STATS --}}
    @foreach($heroStats as $st)
    <form id="delete-hero-{{ $st->id }}" action="{{ route('admin.hero-stats.delete', $st) }}" method="POST" style="display:none;" onsubmit="return confirm('Hapus statistik ini?')">
        @csrf
        @method('DELETE')
    </form>
    @endforeach

    {{-- ADD NEW HERO STAT FORM --}}
    <div style="background:var(--bg); border:1px solid var(--border); border-radius:8px; padding:1rem; margin-top:1rem;">
        <div style="font-weight:600; font-size:13px; margin-bottom:0.75rem;">+ Tambah Angka Statistik Baru</div>
        <form action="{{ route('admin.hero-stats.store') }}" method="POST">
            @csrf
            <div style="display:grid; grid-template-columns: 140px 1fr 90px auto; gap:0.75rem; align-items:flex-end;">
                <div>
                    <label class="form-label" style="font-size:12px;">Angka</label>
                    <input type="text" name="stat_number" placeholder="Misal: 250" class="form-control" required>
                </div>
                <div>
                    <label class="form-label" style="font-size:12px;">Label Statistik</label>
                    <input type="text" name="stat_label" placeholder="Misal: Proyek Selesai" class="form-control" required>
                </div>
                <div>
                    <label class="form-label" style="font-size:12px;">Urutan</label>
                    <input type="number" name="sort_order" value="{{ $heroStats->count() + 1 }}" class="form-control">
                </div>
                <div>
                    <button type="submit" class="btn btn-secondary">+ Tambah Angka</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endif

{{-- 01. MODUL HOME - ABOUT SNIPPET --}}
@if(isset($sections['about_snippet']))
@php $ab = $sections['about_snippet']; $abExtra = $ab->extra_json ?? []; @endphp
<div class="card">
    <div class="card-header">
        <div class="card-title">01. Modul Home — About Us (Snippet)</div>
        <span class="badge {{ $ab->is_visible ? 'badge-success' : 'badge-warning' }}">{{ $ab->is_visible ? 'Visible' : 'Hidden' }}</span>
    </div>
    <form action="{{ route('admin.home.sections.update', $ab) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="grid-3">
            <div class="form-group">
                <label class="form-label">Nomor Section</label>
                <input type="text" name="section_number" class="form-control" value="{{ $ab->section_number }}">
            </div>
            <div class="form-group">
                <label class="form-label">Label Section</label>
                <input type="text" name="section_label" class="form-control" value="{{ $ab->section_label }}">
            </div>
            <div class="form-group">
                <label class="form-label">Teks Filosofis Kanan Atas</label>
                <input type="text" name="subtitle" class="form-control" value="{{ $ab->subtitle }}">
            </div>
        </div>
        <div class="form-group">
            <label class="form-label">Headline Utama Section About</label>
            <input type="text" name="title" class="form-control" value="{{ $ab->title }}">
        </div>
        <div class="grid-2">
            <div class="form-group">
                <label class="form-label">Teks Perkenalan Kiri (Rich Text / HTML)</label>
                <textarea name="description" class="form-control" rows="4">{{ $ab->description }}</textarea>
            </div>
            <div class="form-group">
                <label class="form-label">Teks Perkenalan Kanan (Rich Text / HTML)</label>
                <textarea name="extra[right_description]" class="form-control" rows="4">{{ $abExtra['right_description'] ?? '' }}</textarea>
            </div>
        </div>
        <div class="grid-2">
            <div style="border:1px solid var(--border); padding:1rem; border-radius:8px;">
                <div class="form-group">
                    <label class="form-label">Slot Gambar 1 (Kiri Asimetris)</label>
                    <input type="file" name="image_1_file" class="form-control" accept="image/*">
                    @if($ab->image_1)
                        <img src="{{ asset($ab->image_1) }}" class="img-preview" style="margin-top:8px;">
                    @endif
                </div>
                <div class="form-group">
                    <label class="form-label">Caption Gambar 1</label>
                    <input type="text" name="image_1_caption" class="form-control" value="{{ $ab->image_1_caption }}">
                </div>
            </div>
            <div style="border:1px solid var(--border); padding:1rem; border-radius:8px;">
                <div class="form-group">
                    <label class="form-label">Slot Gambar 2 (Kanan Asimetris)</label>
                    <input type="file" name="image_2_file" class="form-control" accept="image/*">
                    @if($ab->image_2)
                        <img src="{{ asset($ab->image_2) }}" class="img-preview" style="margin-top:8px;">
                    @endif
                </div>
                <div class="form-group">
                    <label class="form-label">Caption Gambar 2</label>
                    <input type="text" name="image_2_caption" class="form-control" value="{{ $ab->image_2_caption }}">
                </div>
            </div>
        </div>
        <div style="margin-top:1rem; display:flex; align-items:center; justify-content:space-between;">
            <label style="display:flex; align-items:center; gap:0.5rem;">
                <input type="checkbox" name="is_visible" value="1" {{ $ab->is_visible ? 'checked' : '' }}> Tampilkan Section 01. About Us
            </label>
            <button type="submit" class="btn btn-primary">Simpan 01. About Snippet</button>
        </div>
    </form>
</div>
@endif

{{-- 02. MODUL HOME - OUR SUCCESS / MILESTONES --}}
@if(isset($sections['milestones']))
@php $msSec = $sections['milestones']; @endphp
<div class="card">
    <div class="card-header">
        <div class="card-title">02. Modul Home — Our Success / Milestones</div>
        <span class="badge {{ $msSec->is_visible ? 'badge-success' : 'badge-warning' }}">{{ $msSec->is_visible ? 'Visible' : 'Hidden' }}</span>
    </div>
    <form action="{{ route('admin.home.sections.update', $msSec) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="grid-3">
            <div class="form-group">
                <label class="form-label">Nomor Section</label>
                <input type="text" name="section_number" class="form-control" value="{{ $msSec->section_number }}">
            </div>
            <div class="form-group">
                <label class="form-label">Label Section</label>
                <input type="text" name="section_label" class="form-control" value="{{ $msSec->section_label }}">
            </div>
            <div class="form-group">
                <label class="form-label">Gambar Banner Bawah Milestones</label>
                <input type="file" name="image_1_file" class="form-control" accept="image/*">
                @if($msSec->image_1)
                    <img src="{{ asset($msSec->image_1) }}" class="img-preview" style="margin-top:6px;">
                @endif
            </div>
        </div>
        <div class="form-group">
            <label class="form-label">Headline Pencapaian Perusahaan</label>
            <input type="text" name="title" class="form-control" value="{{ $msSec->title }}">
        </div>
        <div style="display:flex; align-items:center; justify-content:space-between;">
            <label style="display:flex; align-items:center; gap:0.5rem;">
                <input type="checkbox" name="is_visible" value="1" {{ $msSec->is_visible ? 'checked' : '' }}> Tampilkan Section 02. Our Success
            </label>
            <button type="submit" class="btn btn-primary">Simpan Header & Gambar Milestones</button>
        </div>
    </form>

    <hr style="border:none; border-top:1px solid var(--border); margin:1.5rem 0;">
    <div style="font-weight:600; margin-bottom:0.75rem;">CRUD Blok Section 02 — Milestones / Keunggulan (Sistem Bulk Update)</div>

    {{-- BULK UPDATE FORM FOR MILESTONES --}}
    <form action="{{ route('admin.milestones.bulk-update') }}" method="POST">
        @csrf
        <table>
            <thead>
                <tr>
                    <th style="width:280px;">Headline</th>
                    <th>Deskripsi Singkat</th>
                    <th style="width:90px;">Urutan</th>
                    <th style="width:70px; text-align:center;">Aktif</th>
                    <th style="width:90px; text-align:center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($milestones as $mItem)
                <tr>
                    <td>
                        <input type="text" name="milestones[{{ $mItem->id }}][headline]" value="{{ $mItem->headline ?: $mItem->number_value }}" class="form-control" placeholder="Contoh: Teknologi Modern / 250+" required>
                    </td>
                    <td>
                        <textarea name="milestones[{{ $mItem->id }}][description]" class="form-control" rows="2" placeholder="Deskripsi singkat pencapaian..." required>{{ $mItem->description }}</textarea>
                    </td>
                    <td>
                        <input type="number" name="milestones[{{ $mItem->id }}][sort_order]" value="{{ $mItem->sort_order }}" class="form-control">
                    </td>
                    <td style="text-align:center;">
                        <input type="checkbox" name="milestones[{{ $mItem->id }}][is_active]" value="1" {{ $mItem->is_active ? 'checked' : '' }}>
                    </td>
                    <td style="text-align:center; white-space:nowrap;">
                        <button type="submit" form="delete-ms-{{ $mItem->id }}" class="btn btn-danger btn-sm">Hapus</button>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        <div style="margin-top:1rem; display:flex; justify-content:flex-end;">
            <button type="submit" class="btn btn-primary">Simpan Semua Blok Milestones (Bulk Update)</button>
        </div>
    </form>

    {{-- HIDDEN DELETE FORMS FOR MILESTONES --}}
    @foreach($milestones as $mItem)
    <form id="delete-ms-{{ $mItem->id }}" action="{{ route('admin.milestones.delete', $mItem) }}" method="POST" style="display:none;" onsubmit="return confirm('Hapus blok milestone ini?')">
        @csrf
        @method('DELETE')
    </form>
    @endforeach

    {{-- ADD NEW MILESTONE FORM --}}
    <div style="background:var(--bg); border:1px solid var(--border); border-radius:8px; padding:1rem; margin-top:1rem;">
        <div style="font-weight:600; font-size:13px; margin-bottom:0.75rem;">+ Tambah Blok Milestone Baru</div>
        <form action="{{ route('admin.milestones.store') }}" method="POST">
            @csrf
            <div style="display:grid; grid-template-columns: 240px 1fr 90px auto; gap:0.75rem; align-items:flex-end;">
                <div>
                    <label class="form-label" style="font-size:12px;">Headline</label>
                    <input type="text" name="headline" placeholder="Misal: Standar Proyek / 250+" class="form-control" required>
                </div>
                <div>
                    <label class="form-label" style="font-size:12px;">Deskripsi Singkat</label>
                    <input type="text" name="description" placeholder="Deskripsi singkat pencapaian..." class="form-control" required>
                </div>
                <div>
                    <label class="form-label" style="font-size:12px;">Urutan</label>
                    <input type="number" name="sort_order" value="{{ $milestones->count() + 1 }}" class="form-control">
                </div>
                <div>
                    <button type="submit" class="btn btn-secondary">+ Tambah Blok</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endif

{{-- 03. MODUL HOME - FEATURED PRODUCTS (SELECT / CHECKLIST) --}}
@if(isset($sections['featured_products']))
@php $fpSec = $sections['featured_products']; @endphp
<div class="card">
    <div class="card-header">
        <div class="card-title">03. Modul Home — Featured Products (Projects Section)</div>
        <span class="badge {{ $fpSec->is_visible ? 'badge-success' : 'badge-warning' }}">{{ $fpSec->is_visible ? 'Visible' : 'Hidden' }}</span>
    </div>
    <form action="{{ route('admin.home.sections.update', $fpSec) }}" method="POST">
        @csrf
        @method('PUT')
        <input type="hidden" name="featured_product_ids_present" value="1">
        <div class="grid-3">
            <div class="form-group">
                <label class="form-label">Nomor Section</label>
                <input type="text" name="section_number" class="form-control" value="{{ $fpSec->section_number }}">
            </div>
            <div class="form-group">
                <label class="form-label">Label Section</label>
                <input type="text" name="section_label" class="form-control" value="{{ $fpSec->section_label }}">
            </div>
            <div class="form-group">
                <label class="form-label">Teks & Link Tombol CTA</label>
                <div style="display:flex; gap:0.5rem;">
                    <input type="text" name="button_text" class="form-control" value="{{ $fpSec->button_text }}" placeholder="Learn More">
                    <input type="text" name="button_url" class="form-control" value="{{ $fpSec->button_url }}" placeholder="/projects">
                </div>
            </div>
        </div>
        <div class="grid-3">
            <div class="form-group">
                <label class="form-label">Headline Section</label>
                <input type="text" name="title" class="form-control" value="{{ $fpSec->title }}">
            </div>
            <div class="form-group">
                <label class="form-label">Deskripsi Singkat</label>
                <input type="text" name="description" class="form-control" value="{{ $fpSec->description }}">
            </div>
            <div class="form-group">
                <label class="form-label">Judul Showcase Material (Kiri)</label>
                <input type="text" name="extra[materials_title]" class="form-control" value="{{ $fpSec->extra_json['materials_title'] ?? 'Pilihan Material' }}" placeholder="Pilihan Material">
            </div>
        </div>

        <div class="form-group" style="margin-top:0.5rem;">
            <label class="form-label">Checklist Produk Unggulan dari Master Data Produk (Pilih produk yang ditampilkan di Home):</label>
            <div class="grid-2" style="margin-top:0.5rem;">
                @foreach($products as $pItem)
                <label style="display:flex; align-items:center; gap:0.75rem; padding:0.75rem; border:1px solid var(--border); border-radius:8px; cursor:pointer; background:#faf9f6;">
                    <input type="checkbox" name="featured_product_ids[]" value="{{ $pItem->id }}" {{ $pItem->is_featured_home ? 'checked' : '' }} style="width:18px; height:18px;">
                    <img src="{{ asset($pItem->home_card_image ?: $pItem->featured_image) }}" class="img-preview" style="height:44px; width:64px;">
                    <div>
                        <div style="font-weight:600;">{{ $pItem->title }}</div>
                        <div style="font-size:12px; color:var(--muted);">Slug: /projects/{{ $pItem->slug }} ({{ strtoupper($pItem->status) }})</div>
                    </div>
                </label>
                @endforeach
            </div>
        </div>

        <div style="margin-top:1rem; display:flex; align-items:center; justify-content:space-between;">
            <label style="display:flex; align-items:center; gap:0.5rem;">
                <input type="checkbox" name="is_visible" value="1" {{ $fpSec->is_visible ? 'checked' : '' }}> Tampilkan Section 03. Featured Products
            </label>
            <button type="submit" class="btn btn-primary">Simpan Pilihan Featured Products</button>
        </div>
    </form>

    <hr style="border:none; border-top:1px solid var(--border); margin:1.5rem 0;">
    <div style="font-weight:600; margin-bottom:0.25rem;">Showcase Pilihan Material Kayu 3D (Samping Kiri Deskripsi)</div>
    <p style="font-size:13px; color:var(--muted); margin-bottom:1rem;">
        Kelola sampel kubus material kayu yang berputar/berjalan dari kanan ke kiri dengan efek glassmorphism saat di-hover. (Tampil maksimal ~5 item di layar desktop sebelum bergulir).
    </p>

    {{-- BULK UPDATE FORM FOR WOOD MATERIALS --}}
    <form action="{{ route('admin.wood-materials.bulk-update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <table>
            <thead>
                <tr>
                    <th style="width:60px; text-align:center;">Sampel</th>
                    <th style="width:150px;">Kategori</th>
                    <th style="width:200px;">Nama Material</th>
                    <th>Sub-label / Keterangan</th>
                    <th style="width:180px;">Ganti Gambar</th>
                    <th style="width:70px;">Urutan</th>
                    <th style="width:60px; text-align:center;">Aktif</th>
                    <th style="width:70px; text-align:center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($woodMaterials as $wm)
                <tr>
                    <td style="text-align:center; background:#121615; border-radius:6px; padding:4px;">
                        <img src="{{ asset($wm->image) }}" alt="{{ $wm->name }}" style="height:40px; width:40px; object-fit:contain; filter:drop-shadow(0 4px 6px rgba(0,0,0,0.6));">
                    </td>
                    <td>
                        <select name="materials[{{ $wm->id }}][category]" class="form-control" style="font-size:12px; font-weight:600;">
                            <option value="solid_wood" {{ $wm->category === 'solid_wood' ? 'selected' : '' }}>Solid Wood</option>
                            <option value="veneer" {{ $wm->category === 'veneer' ? 'selected' : '' }}>Veneer</option>
                            <option value="engineering_wood" {{ $wm->category === 'engineering_wood' ? 'selected' : '' }}>Engineering Wood</option>
                        </select>
                    </td>
                    <td>
                        <input type="text" name="materials[{{ $wm->id }}][name]" value="{{ $wm->name }}" class="form-control" required>
                    </td>
                    <td>
                        <input type="text" name="materials[{{ $wm->id }}][subtitle]" value="{{ $wm->subtitle }}" class="form-control" placeholder="Contoh: Solid Hardwood">
                    </td>
                    <td>
                        <input type="file" name="materials[{{ $wm->id }}][image_file]" class="form-control" accept="image/*" style="font-size:11px;">
                    </td>
                    <td>
                        <input type="number" name="materials[{{ $wm->id }}][sort_order]" value="{{ $wm->sort_order }}" class="form-control">
                    </td>
                    <td style="text-align:center;">
                        <input type="checkbox" name="materials[{{ $wm->id }}][is_active]" value="1" {{ $wm->is_active ? 'checked' : '' }}>
                    </td>
                    <td style="text-align:center; white-space:nowrap;">
                        <button type="submit" form="delete-wm-{{ $wm->id }}" class="btn btn-danger btn-sm">Hapus</button>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        <div style="margin-top:1rem; display:flex; justify-content:flex-end;">
            <button type="submit" class="btn btn-primary">Simpan Semua Material Kayu (Bulk Update)</button>
        </div>
    </form>

    {{-- HIDDEN DELETE FORMS FOR WOOD MATERIALS --}}
    @foreach($woodMaterials as $wm)
    <form id="delete-wm-{{ $wm->id }}" action="{{ route('admin.wood-materials.delete', $wm) }}" method="POST" style="display:none;" onsubmit="return confirm('Hapus sampel material kayu ini?')">
        @csrf
        @method('DELETE')
    </form>
    @endforeach

    {{-- ADD NEW WOOD MATERIAL FORM --}}
    <div style="background:var(--bg); border:1px solid var(--border); border-radius:8px; padding:1rem; margin-top:1rem;">
        <div style="font-weight:600; font-size:13px; margin-bottom:0.75rem;">+ Tambah Sampel Material Kayu Baru</div>
        <form action="{{ route('admin.wood-materials.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div style="display:grid; grid-template-columns: 160px 180px 180px 170px 70px auto; gap:0.75rem; align-items:flex-end;">
                <div>
                    <label class="form-label" style="font-size:12px;">Kategori Grup</label>
                    <select name="category" class="form-control" style="font-size:12px; font-weight:600;" required>
                        <option value="solid_wood">Solid Wood</option>
                        <option value="veneer">Veneer</option>
                        <option value="engineering_wood">Engineering Wood</option>
                    </select>
                </div>
                <div>
                    <label class="form-label" style="font-size:12px;">Nama Material</label>
                    <input type="text" name="name" placeholder="Misal: Brazilian Rosewood" class="form-control" required>
                </div>
                <div>
                    <label class="form-label" style="font-size:12px;">Sub-label / Keterangan</label>
                    <input type="text" name="subtitle" placeholder="Misal: Solid Wood Alami" class="form-control">
                </div>
                <div>
                    <label class="form-label" style="font-size:12px;">Upload Gambar (Auto-WebP)</label>
                    <input type="file" name="image_file" class="form-control" accept="image/*" style="font-size:11px;">
                </div>
                <div>
                    <label class="form-label" style="font-size:12px;">Urutan</label>
                    <input type="number" name="sort_order" value="{{ $woodMaterials->count() + 1 }}" class="form-control">
                </div>
                <div>
                    <button type="submit" class="btn btn-secondary">+ Tambah Material</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endif

{{-- 04. MODUL HOME - EVENTS --}}
@if(isset($sections['events']))
@php $evSec = $sections['events']; $evItems = $evSec->extra_json['items'] ?? []; @endphp
<div class="card">
    <div class="card-header">
        <div class="card-title">04. Modul Home — Events & Achievements</div>
        <span class="badge {{ $evSec->is_visible ? 'badge-success' : 'badge-warning' }}">{{ $evSec->is_visible ? 'Visible' : 'Hidden' }}</span>
    </div>
    <form action="{{ route('admin.home.sections.update', $evSec) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="grid-3">
            <div class="form-group">
                <label class="form-label">Nomor Section</label>
                <input type="text" name="section_number" class="form-control" value="{{ $evSec->section_number }}">
            </div>
            <div class="form-group">
                <label class="form-label">Label Section</label>
                <input type="text" name="section_label" class="form-control" value="{{ $evSec->section_label }}">
            </div>
            <div class="form-group">
                <label class="form-label">Headline Section</label>
                <input type="text" name="title" class="form-control" value="{{ $evSec->title }}">
            </div>
        </div>
        <div class="form-group">
            <label class="form-label">Deskripsi Section</label>
            <input type="text" name="description" class="form-control" value="{{ $evSec->description }}">
        </div>
        <div class="grid-2">
            <div class="form-group">
                <label class="form-label">Gambar Utama Kiri</label>
                <input type="file" name="image_1_file" class="form-control" accept="image/*">
            </div>
            <div class="form-group">
                <label class="form-label">Gambar Sudut Kanan</label>
                <input type="file" name="image_2_file" class="form-control" accept="image/*">
            </div>
        </div>
        <div class="grid-2">
            @foreach($evItems as $idx => $ev)
            <div style="border:1px solid var(--border); padding:1rem; border-radius:8px;">
                <div style="font-weight:600; margin-bottom:0.5rem;">Event Item #{{ $idx + 1 }}</div>
                <input type="hidden" name="events_items[{{ $idx }}][image]" value="{{ $ev['image'] ?? '' }}">
                <div class="grid-2">
                    <div class="form-group">
                        <label class="form-label">Nomor</label>
                        <input type="text" name="events_items[{{ $idx }}][number]" class="form-control" value="{{ $ev['number'] ?? '01' }}">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Tanggal</label>
                        <input type="text" name="events_items[{{ $idx }}][date]" class="form-control" value="{{ $ev['date'] ?? '' }}">
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label">Judul Event</label>
                    <input type="text" name="events_items[{{ $idx }}][title]" class="form-control" value="{{ $ev['title'] ?? '' }}">
                </div>
                <div class="form-group">
                    <label class="form-label">Ganti Gambar Event</label>
                    <input type="file" name="events_files[{{ $idx }}]" class="form-control" accept="image/*">
                </div>
            </div>
            @endforeach
        </div>
        <div style="margin-top:1rem; display:flex; align-items:center; justify-content:space-between;">
            <label style="display:flex; align-items:center; gap:0.5rem;">
                <input type="checkbox" name="is_visible" value="1" {{ $evSec->is_visible ? 'checked' : '' }}> Tampilkan Section 04. Events
            </label>
            <button type="submit" class="btn btn-primary">Simpan 04. Events</button>
        </div>
    </form>
</div>
@endif

{{-- 05. MODUL HOME - FAQS SNIPPET (SELECT / CHECKLIST) --}}
@if(isset($sections['faqs']))
@php $faqSec = $sections['faqs']; @endphp
<div class="card">
    <div class="card-header">
        <div class="card-title">05. Modul Home — FAQs (Snippet Accordion)</div>
        <span class="badge {{ $faqSec->is_visible ? 'badge-success' : 'badge-warning' }}">{{ $faqSec->is_visible ? 'Visible' : 'Hidden' }}</span>
    </div>
    <form action="{{ route('admin.home.sections.update', $faqSec) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <input type="hidden" name="featured_faq_ids_present" value="1">
        <div class="grid-3">
            <div class="form-group">
                <label class="form-label">Nomor Section</label>
                <input type="text" name="section_number" class="form-control" value="{{ $faqSec->section_number }}">
            </div>
            <div class="form-group">
                <label class="form-label">Label Section</label>
                <input type="text" name="section_label" class="form-control" value="{{ $faqSec->section_label }}">
            </div>
            <div class="form-group">
                <label class="form-label">Gambar Samping FAQ</label>
                <input type="file" name="image_1_file" class="form-control" accept="image/*">
            </div>
        </div>
        <div class="form-group">
            <label class="form-label">Headline FAQ Section</label>
            <input type="text" name="title" class="form-control" value="{{ $faqSec->title }}">
        </div>
        <div class="form-group">
            <label class="form-label">Checklist FAQ Unggulan dari Master Data FAQ:</label>
            <div style="display:flex; flex-direction:column; gap:0.5rem; margin-top:0.5rem;">
                @foreach($faqs as $fItem)
                <label style="display:flex; align-items:center; gap:0.75rem; padding:0.65rem 0.9rem; border:1px solid var(--border); border-radius:8px; background:#faf9f6; cursor:pointer;">
                    <input type="checkbox" name="featured_faq_ids[]" value="{{ $fItem->id }}" {{ $fItem->is_featured_home ? 'checked' : '' }} style="width:18px; height:18px;">
                    <div>
                        <strong>{{ $fItem->question }}</strong>
                        <span class="badge badge-dark" style="margin-left:6px;">{{ $fItem->category }}</span>
                    </div>
                </label>
                @endforeach
            </div>
        </div>
        <div style="margin-top:1rem; display:flex; align-items:center; justify-content:space-between;">
            <label style="display:flex; align-items:center; gap:0.5rem;">
                <input type="checkbox" name="is_visible" value="1" {{ $faqSec->is_visible ? 'checked' : '' }}> Tampilkan Section 05. FAQs di Home
            </label>
            <button type="submit" class="btn btn-primary">Simpan Pilihan FAQ Home</button>
        </div>
    </form>
</div>
@endif

{{-- 06. MODUL HOME - BOTTOM CTA (LET'S BEGIN) --}}
@if(isset($sections['bottom_cta']))
@php $ctaSec = $sections['bottom_cta']; $ctaExtra = $ctaSec->extra_json ?? []; @endphp
<div class="card">
    <div class="card-header">
        <div class="card-title">06. Modul Home — Bottom CTA (Let's Begin)</div>
        <span class="badge {{ $ctaSec->is_visible ? 'badge-success' : 'badge-warning' }}">{{ $ctaSec->is_visible ? 'Visible' : 'Hidden' }}</span>
    </div>
    <form action="{{ route('admin.home.sections.update', $ctaSec) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <input type="hidden" name="section_number" value="{{ $ctaSec->section_number }}">
        <div class="grid-2">
            <div style="border:1px solid var(--border); padding:1rem; border-radius:8px;">
                <div style="font-weight:600; margin-bottom:0.75rem;">Kartu Kiri (Our Project)</div>
                <div class="form-group">
                    <label class="form-label">Label Kecil Kartu Kiri</label>
                    <input type="text" name="section_label" class="form-control" value="{{ $ctaSec->section_label }}">
                </div>
                <div class="form-group">
                    <label class="form-label">Headline Kartu Kiri (Bisa gunakan &lt;br/&gt;)</label>
                    <input type="text" name="title" class="form-control" value="{{ $ctaSec->title }}">
                </div>
                <div class="grid-2">
                    <div class="form-group">
                        <label class="form-label">Teks Tombol</label>
                        <input type="text" name="button_text" class="form-control" value="{{ $ctaSec->button_text }}">
                    </div>
                    <div class="form-group">
                        <label class="form-label">URL Tombol</label>
                        <input type="text" name="button_url" class="form-control" value="{{ $ctaSec->button_url }}">
                    </div>
                </div>
            </div>

            <div style="border:1px solid var(--border); padding:1rem; border-radius:8px;">
                <div style="font-weight:600; margin-bottom:0.75rem;">Kartu Kanan (Contact Us — Let's Begin)</div>
                <div class="form-group">
                    <label class="form-label">Label Kecil Kartu Kanan</label>
                    <input type="text" name="extra[card2_label]" class="form-control" value="{{ $ctaExtra['card2_label'] ?? 'Contact Us ' }}">
                </div>
                <div class="form-group">
                    <label class="form-label">Headline Ajakan (Call to Action)</label>
                    <input type="text" name="extra[card2_title]" class="form-control" value="{{ $ctaExtra['card2_title'] ?? '' }}">
                </div>
                <div class="grid-2">
                    <div class="form-group">
                        <label class="form-label">Teks Tombol Kanan</label>
                        <input type="text" name="extra[card2_button_text]" class="form-control" value="{{ $ctaExtra['card2_button_text'] ?? 'Get in touch' }}">
                    </div>
                    <div class="form-group">
                        <label class="form-label">URL Tombol Kanan</label>
                        <input type="text" name="extra[card2_button_url]" class="form-control" value="{{ $ctaExtra['card2_button_url'] ?? '/contact/contact-v1' }}">
                    </div>
                </div>
            </div>
        </div>
        <div class="form-group" style="margin-top:1rem;">
            <label class="form-label">Ganti Background Image Bottom CTA (Opsional, Auto-WebP)</label>
            <input type="file" name="image_1_file" class="form-control" accept="image/*">
        </div>
        <div style="margin-top:1rem; display:flex; align-items:center; justify-content:space-between;">
            <label style="display:flex; align-items:center; gap:0.5rem;">
                <input type="checkbox" name="is_visible" value="1" {{ $ctaSec->is_visible ? 'checked' : '' }}> Tampilkan Bottom CTA Section
            </label>
            <button type="submit" class="btn btn-primary">Simpan Bottom CTA</button>
        </div>
    </form>
</div>
@endif

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const el = document.getElementById('home-sections-sortable');
    if (el && typeof Sortable !== 'undefined') {
        Sortable.create(el, {
            handle: '.drag-handle',
            animation: 150,
            onEnd: function () {
                const order = Array.from(el.querySelectorAll('tr[data-id]')).map(tr => tr.getAttribute('data-id'));
                fetch('{{ route("admin.home.sections.reorder") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({ order })
                }).then(() => {
                    const b = document.getElementById('reorder-home-badge');
                    b.style.display = 'inline-block';
                    setTimeout(() => b.style.display = 'none', 2000);
                });
            }
        });
    }
});
</script>
@endpush
@endsection
