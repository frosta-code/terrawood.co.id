@extends('layouts.admin')
@section('title', 'Modul Inbox Leads & Pengaturan Contact Us')
@section('header', 'Modul Inbox Leads & Pengaturan Halaman Contact Us')

@section('content')
@php $cContent = $page->content_json ?? []; @endphp
<div class="grid-2">
    {{-- PENGATURAN TEKS & FORM CONTACT US --}}
    <div class="card">
        <div class="card-header">
            <div class="card-title">Pengaturan Halaman Contact Us (Zero Hardcoding)</div>
        </div>
        <form action="{{ route('admin.contact-page.update') }}" method="POST">
            @csrf
            <div class="grid-2">
                <div class="form-group">
                    <label class="form-label">Pilihan Layout Contact Us</label>
                    <select name="layout_variant" class="form-control">
                        <option value="v1" {{ ($cContent['layout_variant'] ?? 'v1') === 'v1' ? 'selected' : '' }}>Contact V.1 (2 Kolom Dark — Default Luzen)</option>
                        <option value="v2" {{ ($cContent['layout_variant'] ?? 'v1') === 'v2' ? 'selected' : '' }}>Contact V.2 (Centered Light)</option>
                        <option value="v3" {{ ($cContent['layout_variant'] ?? 'v1') === 'v3' ? 'selected' : '' }}>Contact V.3 (Glass Background)</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Teks Tombol Submit</label>
                    <input type="text" name="submit_button_text" class="form-control" value="{{ $cContent['submit_button_text'] ?? 'Send a messages' }}">
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">Headline Kolom Kiri</label>
                <input type="text" name="heading" class="form-control" value="{{ $cContent['heading'] ?? 'Connect with us for your next project' }}">
            </div>
            <div class="form-group">
                <label class="form-label">Deskripsi Kolom Kiri</label>
                <textarea name="description" class="form-control" rows="3">{{ $cContent['description'] ?? '' }}</textarea>
            </div>
            <div class="grid-2">
                <div class="form-group">
                    <label class="form-label">Placeholder Nama</label>
                    <input type="text" name="placeholder_name" class="form-control" value="{{ $cContent['placeholder_name'] ?? 'Your full name' }}">
                </div>
                <div class="form-group">
                    <label class="form-label">Placeholder Email</label>
                    <input type="text" name="placeholder_email" class="form-control" value="{{ $cContent['placeholder_email'] ?? 'Email address' }}">
                </div>
            </div>
            <div class="grid-2">
                <div class="form-group">
                    <label class="form-label">Placeholder Telepon</label>
                    <input type="text" name="placeholder_phone" class="form-control" value="{{ $cContent['placeholder_phone'] ?? 'Phone number' }}">
                </div>
                <div class="form-group">
                    <label class="form-label">Placeholder Pesan</label>
                    <input type="text" name="placeholder_message" class="form-control" value="{{ $cContent['placeholder_message'] ?? 'Project information' }}">
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">Pesan Sukses Setelah Submit</label>
                <input type="text" name="success_message" class="form-control" value="{{ $cContent['success_message'] ?? 'Thank you! Your submission has been received!' }}">
            </div>
            <div class="form-group">
                <label style="display:flex; align-items:center; gap:0.5rem;">
                    <input type="checkbox" name="show_contact_details" value="1" {{ !empty($cContent['show_contact_details']) ? 'checked' : '' }}>
                    Tampilkan Detail Alamat, Email & Telepon di Bawah Deskripsi Kolom Kiri
                </label>
            </div>
            <button type="submit" class="btn btn-primary">Simpan Pengaturan Contact Us</button>
        </form>
    </div>

    {{-- NOTIFIKASI EMAIL OPSIONAL --}}
    <div class="card">
        <div class="card-header">
            <div class="card-title">Notifikasi Email Alert Leads (Opsional)</div>
        </div>
        <form action="{{ route('admin.settings.update') }}" method="POST">
            @csrf
            <div class="form-group">
                <label style="display:flex; align-items:center; gap:0.75rem; cursor:pointer; font-weight:600;">
                    <label class="switch">
                        <input type="checkbox" name="contact_email_notify" value="1" {{ ($settings['contact_email_notify'] ?? '0') === '1' ? 'checked' : '' }}>
                        <span class="slider"></span>
                    </label>
                    Aktifkan Pengiriman Email Alert Otomatis saat Ada Pesan Masuk
                </label>
            </div>
            <div class="form-group">
                <label class="form-label">Alamat Email Admin Penerima Notifikasi</label>
                <input type="email" name="contact_admin_email" class="form-control" value="{{ $settings['contact_admin_email'] ?? 'admin@terrawood.co.id' }}">
            </div>
            <button type="submit" class="btn btn-secondary">Simpan Pengaturan Notifikasi Email</button>
        </form>
    </div>
</div>

{{-- TABEL INBOX PESAN MASUK --}}
<div class="card">
    <div class="card-header">
        <div class="card-title">Modul Inbox / Semua Leads Masuk ({{ $messages->count() }})</div>
    </div>
    @if($messages->isEmpty())
        <p style="color:var(--muted); padding:1rem 0;">Belum ada pesan yang masuk melalui form Contact Us.</p>
    @else
        <table>
            <thead>
                <tr>
                    <th>Status</th>
                    <th>Tanggal</th>
                    <th>Nama & Kontak Pengunjung</th>
                    <th>Isi Pesan / Project Information</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($messages as $msg)
                <tr style="background: {{ $msg->is_read ? 'transparent' : '#fefce8' }};">
                    <td>
                        @if($msg->is_read)
                            <span class="badge badge-dark">Sudah Dibaca</span>
                        @else
                            <span class="badge badge-warning">Baru / Unread</span>
                        @endif
                    </td>
                    <td style="white-space:nowrap; font-size:12px; color:var(--muted);">
                        {{ $msg->created_at->format('d M Y, H:i') }}
                    </td>
                    <td>
                        <strong>{{ $msg->name }}</strong><br>
                        <a href="mailto:{{ $msg->email }}" style="color:var(--accent);">{{ $msg->email }}</a>
                        @if($msg->phone)
                            <br><span style="font-size:12px; color:var(--muted);">Telp: {{ $msg->phone }}</span>
                        @endif
                    </td>
                    <td style="max-width:480px; white-space:pre-wrap;">{{ $msg->message }}</td>
                    <td style="white-space:nowrap;">
                        <form action="{{ route('admin.messages.toggle-read', $msg) }}" method="POST" style="display:inline;">
                            @csrf
                            <button type="submit" class="btn btn-secondary btn-sm">
                                {{ $msg->is_read ? 'Tandai Belum Dibaca' : 'Tandai Sudah Dibaca' }}
                            </button>
                        </form>
                        <form action="{{ route('admin.messages.delete', $msg) }}" method="POST" style="display:inline;" onsubmit="return confirm('Hapus pesan ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>
@endsection
