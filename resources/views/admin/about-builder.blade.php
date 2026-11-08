@extends('layouts.admin')
@section('title', 'About Us — Dynamic Section Builder')
@section('header', 'Halaman About Us — Dynamic Section Builder')

@section('content')
{{-- TAMBAH SECTION BARU DI ABOUT US --}}
<div class="card">
    <div class="card-header">
        <div>
            <div class="card-title">+ Tambah Blok Storytelling Baru di Halaman About Us</div>
            <div class="form-hint">Admin dapat menambahkan blok cerita tambahan, mengunggah gambar latar resolusi tinggi (otomatis dikonversi ke .webp), serta mengatur visibilitas setiap blok.</div>
        </div>
    </div>
    <form action="{{ route('admin.about.sections.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="grid-3">
            <div class="form-group">
                <label class="form-label">Nomor Blok (Misal: 07)</label>
                <input type="text" name="section_number" class="form-control" value="07">
            </div>
            <div class="form-group">
                <label class="form-label">Label Blok (Misal: Philosophy / Workshop)</label>
                <input type="text" name="section_label" class="form-control" placeholder="Our Philosophy" required>
            </div>
            <div class="form-group">
                <label class="form-label">Gambar Besar Resolusi Tinggi (Auto-WebP)</label>
                <input type="file" name="image_primary_file" class="form-control" accept="image/*">
            </div>
        </div>
        <div class="grid-2">
            <div class="form-group">
                <label class="form-label">Judul Utama Blok</label>
                <input type="text" name="title" class="form-control" placeholder="Crafting sustainable timber for generations." required>
            </div>
            <div class="form-group">
                <label class="form-label">Sub-judul / Deskripsi Singkat</label>
                <input type="text" name="subtitle" class="form-control" placeholder="Sub-teks pendukung...">
            </div>
        </div>
        <div class="form-group">
            <label class="form-label">Narasi Panjang Storytelling</label>
            <textarea name="content" class="form-control" rows="3"></textarea>
        </div>
        <button type="submit" class="btn btn-primary">+ Tambahkan Blok ke Halaman About Us</button>
    </form>
</div>

{{-- DAFTAR SECTION ABOUT US --}}
@foreach($sections as $sec)
@php $extra = $sec->extra_json ?? []; @endphp
<div class="card">
    <div class="card-header">
        <div>
            <span class="badge badge-dark">{{ $sec->section_number }}</span>
            <strong style="margin-left:8px; font-size:1rem;">{{ $sec->section_label }}</strong>
            <span style="color:var(--muted); font-size:12px;">({{ $sec->section_key }})</span>
        </div>
        <div style="display:flex; align-items:center; gap:0.75rem;">
            <form action="{{ route('admin.about.sections.toggle', $sec) }}" method="POST" style="display:inline;">
                @csrf
                <label class="switch" title="Aktifkan/Nonaktifkan Section">
                    <input type="checkbox" onchange="this.form.submit()" {{ $sec->is_visible ? 'checked' : '' }}>
                    <span class="slider"></span>
                </label>
            </form>
            @if(str_starts_with($sec->section_key, 'custom_'))
                <form action="{{ route('admin.about.sections.delete', $sec) }}" method="POST" onsubmit="return confirm('Hapus blok section ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm">Hapus Blok</button>
                </form>
            @endif
        </div>
    </div>

    <form action="{{ route('admin.about.sections.update', $sec) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="grid-4">
            <div class="form-group">
                <label class="form-label">Nomor Section</label>
                <input type="text" name="section_number" class="form-control" value="{{ $sec->section_number }}">
            </div>
            <div class="form-group">
                <label class="form-label">Label Section</label>
                <input type="text" name="section_label" class="form-control" value="{{ $sec->section_label }}">
            </div>
            <div class="form-group">
                <label class="form-label">Urutan Tampil</label>
                <input type="number" name="sort_order" class="form-control" value="{{ $sec->sort_order }}">
            </div>
            <div class="form-group">
                <label class="form-label">Ganti Gambar Utama (Auto-WebP)</label>
                <input type="file" name="image_primary_file" class="form-control" accept="image/*">
                @if($sec->image_primary)
                    <img src="{{ asset($sec->image_primary) }}" class="img-preview" style="margin-top:6px;">
                @endif
            </div>
        </div>

        <div class="form-group">
            <label class="form-label">Judul Utama / Narasi Utama</label>
            <textarea name="title" class="form-control" rows="2">{{ $sec->title }}</textarea>
        </div>

        <div class="form-group">
            <label class="form-label">Sub-judul / Deskripsi Pendukung</label>
            <textarea name="subtitle" class="form-control" rows="2">{{ $sec->subtitle }}</textarea>
        </div>

        @if($sec->section_key === 'about_hero')
            <div class="grid-4">
                <div class="form-group">
                    <label class="form-label">Teks Tombol 1</label>
                    <input type="text" name="extra[btn1_text]" class="form-control" value="{{ $extra['btn1_text'] ?? 'Book a Consultation' }}">
                </div>
                <div class="form-group">
                    <label class="form-label">URL Tombol 1</label>
                    <input type="text" name="extra[btn1_url]" class="form-control" value="{{ $extra['btn1_url'] ?? '/contact/contact-v1' }}">
                </div>
                <div class="form-group">
                    <label class="form-label">Teks Tombol 2</label>
                    <input type="text" name="extra[btn2_text]" class="form-control" value="{{ $extra['btn2_text'] ?? 'Learn more' }}">
                </div>
                <div class="form-group">
                    <label class="form-label">URL Tombol 2</label>
                    <input type="text" name="extra[btn2_url]" class="form-control" value="{{ $extra['btn2_url'] ?? '/projects' }}">
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">Label Partner Logos</label>
                <input type="text" name="content" class="form-control" value="{{ $sec->content ?: 'Our partners' }}">
            </div>
        @endif

        @if($sec->section_key === 'about_mission')
            @php $cards = $extra['cards'] ?? []; @endphp
            <div style="font-weight:600; margin-bottom:0.5rem;">3 Kartu Misi & Nilai Perusahaan:</div>
            <div class="grid-3">
                @foreach($cards as $cIdx => $card)
                <div style="border:1px solid var(--border); padding:0.85rem; border-radius:8px; background:#faf9f6;">
                    <input type="hidden" name="mission_cards[{{ $cIdx }}][icon]" value="{{ $card['icon'] ?? '' }}">
                    <div class="form-group">
                        <label class="form-label">Judul Kartu #{{ $cIdx + 1 }}</label>
                        <input type="text" name="mission_cards[{{ $cIdx }}][title]" class="form-control" value="{{ $card['title'] ?? '' }}">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Deskripsi</label>
                        <textarea name="mission_cards[{{ $cIdx }}][description]" class="form-control" rows="2">{{ $card['description'] ?? '' }}</textarea>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Ganti Ikon (SVG/WebP)</label>
                        <input type="file" name="mission_icons[{{ $cIdx }}]" class="form-control" accept="image/*">
                    </div>
                </div>
                @endforeach
            </div>
        @endif

        @if($sec->section_key === 'about_journey')
            @php $steps = $extra['steps'] ?? []; @endphp
            <div style="font-weight:600; margin-bottom:0.5rem;">Timeline Sejarah / Journey (4 Tahap):</div>
            <div class="grid-4">
                @foreach($steps as $sIdx => $step)
                <div style="border:1px solid var(--border); padding:0.85rem; border-radius:8px; background:#faf9f6;">
                    <div class="form-group">
                        <label class="form-label">Tahun</label>
                        <input type="text" name="journey_steps[{{ $sIdx }}][year]" class="form-control" value="{{ $step['year'] ?? '' }}">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Judul Milestone</label>
                        <input type="text" name="journey_steps[{{ $sIdx }}][title]" class="form-control" value="{{ $step['title'] ?? '' }}">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Deskripsi</label>
                        <textarea name="journey_steps[{{ $sIdx }}][description]" class="form-control" rows="3">{{ $step['description'] ?? '' }}</textarea>
                    </div>
                </div>
                @endforeach
            </div>
        @endif

        @if($sec->section_key === 'about_team')
            @php $members = $extra['members'] ?? []; @endphp
            <div style="font-weight:600; margin-bottom:0.5rem;">Daftar Tim Profesional:</div>
            <div class="grid-3">
                @foreach($members as $mIdx => $mem)
                <div style="border:1px solid var(--border); padding:0.85rem; border-radius:8px; background:#faf9f6;">
                    <input type="hidden" name="team_members[{{ $mIdx }}][image]" value="{{ $mem['image'] ?? '' }}">
                    <input type="hidden" name="team_members[{{ $mIdx }}][url]" value="{{ $mem['url'] ?? '#' }}">
                    <div class="form-group">
                        <label class="form-label">Nama Lengkap</label>
                        <input type="text" name="team_members[{{ $mIdx }}][name]" class="form-control" value="{{ $mem['name'] ?? '' }}">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Jabatan / Spesialisasi</label>
                        <input type="text" name="team_members[{{ $mIdx }}][role]" class="form-control" value="{{ $mem['role'] ?? '' }}">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Foto Tim (Auto-WebP)</label>
                        <input type="file" name="team_images[{{ $mIdx }}]" class="form-control" accept="image/*">
                        @if(!empty($mem['image']))
                            <img src="{{ asset($mem['image']) }}" class="img-preview" style="margin-top:6px;">
                        @endif
                    </div>
                </div>
                @endforeach
            </div>
        @endif

        @if(str_starts_with($sec->section_key, 'custom_'))
            <div class="form-group">
                <label class="form-label">Narasi Lengkap</label>
                <textarea name="content" class="form-control" rows="4">{{ $sec->content }}</textarea>
            </div>
        @endif

        <div style="margin-top:1rem; display:flex; align-items:center; justify-content:space-between;">
            <label style="display:flex; align-items:center; gap:0.5rem;">
                <input type="checkbox" name="is_visible" value="1" {{ $sec->is_visible ? 'checked' : '' }}> Aktifkan Section Ini
            </label>
            <button type="submit" class="btn btn-primary">Simpan Perubahan Section {{ $sec->section_number }}</button>
        </div>
    </form>
</div>
@endforeach
@endsection
