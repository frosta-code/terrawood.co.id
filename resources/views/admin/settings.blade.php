@extends('layouts.admin')
@section('title', 'Global Settings & Menu Manager')
@section('header', 'Global Settings: Navbar, Dynamic Menu & Footer')

@section('content')
<form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <div class="grid-2">
        {{-- HEADER & NAVBAR --}}
        <div class="card">
            <div class="card-header">
                <div class="card-title">Navbar & Header Settings</div>
            </div>
            <div class="form-group">
                <label class="form-label">Tipe Logo Navbar</label>
                <select name="navbar_logo_type" class="form-control">
                    <option value="svg" {{ ($settings['navbar_logo_type'] ?? 'svg') === 'svg' ? 'selected' : '' }}>Gunakan Logo Vector Bawaan (Luzen SVG)</option>
                    <option value="image" {{ ($settings['navbar_logo_type'] ?? 'svg') === 'image' ? 'selected' : '' }}>Gunakan File Gambar Upload (SVG/PNG/WebP)</option>
                </select>
            </div>
            <div class="form-group">
                <label class="form-label">Upload Logo Baru (Format SVG / PNG / WebP)</label>
                <input type="file" name="navbar_logo_file" class="form-control" accept=".svg,.png,.jpg,.jpeg,.webp">
                @if(!empty($settings['navbar_logo_image']))
                    <div style="margin-top:0.5rem;">
                        <img src="{{ asset($settings['navbar_logo_image']) }}" alt="Logo" style="height:32px; background:#161615; padding:4px 8px; border-radius:4px;">
                    </div>
                @endif
            </div>
            <div class="form-group">
                <label class="form-label">Upload Favicon / Site Icon (Tab Browser)</label>
                <input type="file" name="site_favicon_file" class="form-control" accept=".png,.jpg,.jpeg,.webp,.ico,.svg">
                @if(!empty($settings['site_favicon']))
                    <div style="margin-top:0.5rem;">
                        <img src="{{ asset($settings['site_favicon']) }}" alt="Favicon" style="height:36px; width:36px; object-fit:cover; border-radius:6px; border:1px solid #cbd5e1;">
                    </div>
                @endif
            </div>
            <div class="grid-2">
                <div class="form-group">
                    <label class="form-label">Teks Tombol CTA Navbar (Pojok Kanan)</label>
                    <input type="text" name="navbar_cta_text" class="form-control" value="{{ $settings['navbar_cta_text'] ?? 'Katalog Kami' }}" placeholder="Contoh: Katalog Kami">
                    <small class="text-muted" style="display:block;margin-top:4px;">Tombol di pojok kanan navbar dengan icon "unduh".</small>
                </div>
                <div class="form-group">
                    <label class="form-label">URL / Link File Katalog</label>
                    <input type="text" name="navbar_cta_url" class="form-control" value="{{ $settings['navbar_cta_url'] ?? '' }}" placeholder="https://... atau path file atau nomor WhatsApp">
                    <small class="text-muted" style="display:block;margin-top:4px;">Bisa diisi link Google Drive / Dropbox, nomor WA, atau upload file PDF di bawah.</small>
                </div>
            </div>
            <div class="grid-2">
                <div class="form-group">
                    <label class="form-label">Upload File Katalog (PDF / Dokumen)</label>
                    <input type="file" name="navbar_catalog_file" class="form-control" accept=".pdf,.doc,.docx,.zip">
                    @if(!empty($settings['navbar_catalog_file']) || (isset($settings['navbar_cta_url']) && str_ends_with(strtolower($settings['navbar_cta_url']), '.pdf')))
                        @php $currentCatFile = $settings['navbar_catalog_file'] ?? $settings['navbar_cta_url']; @endphp
                        <div style="margin-top:6px; font-size:12px; display:flex; align-items:center; gap:8px;">
                            <span style="color:#16a34a; font-weight:600;">✓ File Katalog Aktif:</span>
                            <a href="{{ asset($currentCatFile) }}" target="_blank" style="color:#2563eb; text-decoration:underline;">Lihat / Unduh File Saat Ini</a>
                        </div>
                    @endif
                    <small class="text-muted" style="display:block;margin-top:4px;">Jika upload file baru, link tombol akan otomatis diarahkan ke file ini.</small>
                </div>
                <div class="form-group" style="display:flex; align-items:center; gap:0.75rem; padding-top:1.5rem;">
                    <label class="switch">
                        <input type="checkbox" name="navbar_cta_download" value="1" {{ ($settings['navbar_cta_download'] ?? '1') === '1' ? 'checked' : '' }}>
                        <span class="slider"></span>
                    </label>
                    <div>
                        <span style="font-weight:600;">Mode Download Langsung</span>
                        <small class="text-muted" style="display:block;">Browser akan otomatis mengunduh file saat tombol diklik.</small>
                    </div>
                </div>
            </div>
            <div class="grid-2">
                <div class="form-group">
                    <label class="form-label">Label Menu Dropdown</label>
                    <input type="text" name="navbar_dropdown_label" class="form-control" value="{{ $settings['navbar_dropdown_label'] ?? 'Pages' }}">
                </div>
                <div class="form-group" style="display:flex; align-items:center; gap:0.75rem; padding-top:1.5rem;">
                    <label class="switch">
                        <input type="checkbox" name="navbar_dropdown_enabled" value="1" {{ ($settings['navbar_dropdown_enabled'] ?? '1') === '1' ? 'checked' : '' }}>
                        <span class="slider"></span>
                    </label>
                    <span>Tampilkan Dropdown Menu</span>
                </div>
            </div>

            <hr style="border:none; border-top:1px solid #e2e8f0; margin:1.25rem 0;">
            <div class="card-title" style="margin-bottom:0.85rem; color:#16a34a;">Floating WhatsApp Badge (Pojok Kanan Bawah)</div>
            <div class="grid-2">
                <div class="form-group">
                    <label class="form-label">Teks Badge</label>
                    <input type="text" name="wa_badge_text" class="form-control" value="{{ $settings['wa_badge_text'] ?? 'Get in touch' }}" placeholder="Get in touch">
                </div>
                <div class="form-group">
                    <label class="form-label">Nomor WhatsApp Tujuan</label>
                    <input type="text" name="wa_badge_phone" class="form-control" value="{{ $settings['wa_badge_phone'] ?? '+62 813-8565-5949' }}" placeholder="+62 813-8565-5949">
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">Pesan Chat Otomatis WA (Opsional)</label>
                <input type="text" name="wa_badge_message" class="form-control" value="{{ $settings['wa_badge_message'] ?? '' }}" placeholder="Halo Terrawood, saya ingin berkonsultasi...">
            </div>
            <div class="grid-2">
                <div class="form-group" style="display:flex; align-items:center; gap:0.75rem;">
                    <label class="switch">
                        <input type="checkbox" name="wa_badge_enabled" value="1" {{ ($settings['wa_badge_enabled'] ?? '1') === '1' ? 'checked' : '' }}>
                        <span class="slider"></span>
                    </label>
                    <span>Aktifkan Badge WA</span>
                </div>
                <div class="form-group" style="display:flex; align-items:center; gap:0.75rem;">
                    <label class="switch">
                        <input type="checkbox" name="wa_badge_arrow_enabled" value="1" {{ ($settings['wa_badge_arrow_enabled'] ?? '1') === '1' ? 'checked' : '' }}>
                        <span class="slider"></span>
                    </label>
                    <span>Animasi Panah Penunjuk</span>
                </div>
            </div>
        </div>

        {{-- FOOTER & CONTACT --}}
        <div class="card">
            <div class="card-header">
                <div class="card-title">Footer & Kontak Perusahaan</div>
            </div>
            <div class="form-group">
                <label class="form-label">Tagline Utama Footer</label>
                <input type="text" name="footer_tagline" class="form-control" value="{{ $settings['footer_tagline'] ?? 'Transforming interiors elevating lives' }}">
            </div>
            <div class="form-group">
                <label class="form-label">Teks Besar Bawah Footer (Default: Terra)</label>
                <input type="text" name="footer_brand_text" class="form-control" value="{{ $settings['footer_brand_text'] ?? 'Terra' }}" placeholder="Terra">
            </div>
            <div class="form-group">
                <label class="form-label">Atau Upload Gambar/SVG Kustom Footer (Opsional)</label>
                <input type="file" name="footer_logo_file" class="form-control" accept=".svg,.png,.jpg,.jpeg,.webp">
                @if(!empty($settings['footer_logo_image']))
                    <div style="margin-top:0.5rem;">
                        <img src="{{ asset($settings['footer_logo_image']) }}" alt="Footer Logo" style="height:36px; background:#161615; padding:6px 10px; border-radius:4px;">
                    </div>
                @endif
            </div>
            <div class="form-group">
                <label class="form-label">Alamat Lengkap Perusahaan</label>
                <input type="text" name="company_address" class="form-control" value="{{ $settings['company_address'] ?? '' }}">
            </div>
            <div class="grid-2">
                <div class="form-group">
                    <label class="form-label">Email Perusahaan</label>
                    <input type="text" name="company_email" class="form-control" value="{{ $settings['company_email'] ?? '' }}">
                </div>
                <div class="form-group">
                    <label class="form-label">Nomor Telepon / WhatsApp</label>
                    <input type="text" name="company_phone" class="form-control" value="{{ $settings['company_phone'] ?? '' }}">
                </div>
            </div>
            <div class="grid-2">
                <div class="form-group">
                    <label class="form-label">URL Instagram</label>
                    <input type="text" name="social_instagram" class="form-control" value="{{ $settings['social_instagram'] ?? '' }}">
                </div>
                <div class="form-group">
                    <label class="form-label">URL LinkedIn</label>
                    <input type="text" name="social_linkedin" class="form-control" value="{{ $settings['social_linkedin'] ?? '' }}">
                </div>
            </div>
            <div class="grid-2">
                <div class="form-group">
                    <label class="form-label">URL Facebook</label>
                    <input type="text" name="social_facebook" class="form-control" value="{{ $settings['social_facebook'] ?? '' }}">
                </div>
                <div class="form-group">
                    <label class="form-label">URL WhatsApp Chat</label>
                    <input type="text" name="social_whatsapp" class="form-control" value="{{ $settings['social_whatsapp'] ?? '' }}">
                </div>
            </div>
            <div class="form-group" style="display:flex; align-items:center; gap:0.75rem;">
                <label class="switch">
                    <input type="checkbox" name="footer_show_contact_bar" value="1" {{ ($settings['footer_show_contact_bar'] ?? '0') === '1' ? 'checked' : '' }}>
                    <span class="slider"></span>
                </label>
                <span>Tampilkan Bar Alamat & Sosial Media di Bawah Link Footer</span>
            </div>
            <div style="margin-top: 1rem;">
                <button type="submit" class="btn btn-primary">Simpan Global Settings</button>
            </div>
        </div>
    </div>
</form>

{{-- DYNAMIC MENU MANAGER --}}
<div class="card">
    <div class="card-header">
        <div class="card-title">Dynamic Menu Manager (Navbar Tengah, Dropdown & Footer Links)</div>
    </div>

    <form action="{{ route('admin.menus.store') }}" method="POST" style="background:#faf9f6; padding:1rem; border-radius:8px; border:1px solid var(--border); margin-bottom:1.5rem;">
        @csrf
        <div style="font-weight:600; margin-bottom:0.75rem;">+ Tambah Menu Baru</div>
        <div class="grid-4">
            <div>
                <label class="form-label">Label Menu</label>
                <input type="text" name="label" class="form-control" placeholder="Misal: Our Product" required>
            </div>
            <div>
                <label class="form-label">URL / Link Tujuan</label>
                <input type="text" name="url" class="form-control" placeholder="Misal: /projects atau /faq" required>
            </div>
            <div>
                <label class="form-label">Posisi Menu</label>
                <select name="location" class="form-control">
                    <option value="navbar">Navbar Utama (Tengah)</option>
                    <option value="dropdown_col_1">Dropdown Pages - Kolom 1</option>
                    <option value="dropdown_col_2">Dropdown Pages - Kolom 2</option>
                    <option value="dropdown_col_3">Dropdown Pages - Kolom 3</option>
                    <option value="dropdown_col_4">Dropdown Pages - Kolom 4</option>
                    <option value="footer_col_1">Footer - Kolom 1</option>
                    <option value="footer_col_2">Footer - Kolom 2</option>
                    <option value="footer_col_3">Footer - Kolom 3</option>
                </select>
            </div>
            <div style="display:flex; align-items:flex-end; gap:0.5rem;">
                <div style="flex:1;">
                    <label class="form-label">Urutan</label>
                    <input type="number" name="sort_order" class="form-control" value="10">
                </div>
                <button type="submit" class="btn btn-primary">Tambah</button>
            </div>
        </div>
    </form>

    @php
        $locLabels = [
            'navbar' => 'Navbar Utama (Tengah)',
            'dropdown_col_1' => 'Dropdown Kolom 1',
            'dropdown_col_2' => 'Dropdown Kolom 2',
            'dropdown_col_3' => 'Dropdown Kolom 3',
            'dropdown_col_4' => 'Dropdown Kolom 4',
            'footer_col_1' => 'Footer Kolom 1',
            'footer_col_2' => 'Footer Kolom 2',
            'footer_col_3' => 'Footer Kolom 3',
        ];
    @endphp

    <div class="grid-2">
        @foreach($locLabels as $locKey => $locTitle)
            <div style="border:1px solid var(--border); border-radius:8px; padding:1rem;">
                <div style="font-weight:600; margin-bottom:0.75rem; color:var(--accent);">{{ $locTitle }}</div>
                <table>
                    <thead>
                        <tr>
                            <th>Label</th>
                            <th>URL</th>
                            <th>Urut</th>
                            <th>Aktif</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach(($menus[$locKey] ?? []) as $mItem)
                        <tr>
                            <form action="{{ route('admin.menus.update', $mItem) }}" method="POST">
                                @csrf
                                @method('PUT')
                                <td><input type="text" name="label" value="{{ $mItem->label }}" class="form-control" style="padding:0.35rem 0.5rem; font-size:13px;"></td>
                                <td><input type="text" name="url" value="{{ $mItem->url }}" class="form-control" style="padding:0.35rem 0.5rem; font-size:13px;"></td>
                                <td style="width:65px;"><input type="number" name="sort_order" value="{{ $mItem->sort_order }}" class="form-control" style="padding:0.35rem 0.5rem; font-size:13px;"></td>
                                <td><input type="checkbox" name="is_active" value="1" {{ $mItem->is_active ? 'checked' : '' }}></td>
                                <td style="white-space:nowrap;">
                                    <button type="submit" class="btn btn-secondary btn-sm">Simpan</button>
                            </form>
                            <form action="{{ route('admin.menus.delete', $mItem) }}" method="POST" style="display:inline;" onsubmit="return confirm('Hapus menu ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">&times;</button>
                            </form>
                                </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endforeach
    </div>
</div>
@endsection
