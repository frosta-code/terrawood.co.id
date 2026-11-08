@extends('layouts.admin')
@section('title', 'Master Data FAQ & Drag-and-Drop Ordering')
@section('header', 'Master Data FAQ (Drag & Drop Ordering)')

@section('content')
<div class="grid-2">
    {{-- FORM TAMBAH FAQ --}}
    <div class="card">
        <div class="card-header">
            <div class="card-title">+ Tambah Pertanyaan FAQ Baru</div>
        </div>
        <form action="{{ route('admin.faqs.store') }}" method="POST">
            @csrf
            <div class="form-group">
                <label class="form-label">Kategori FAQ (Misal: Tentang Produk, Pengiriman, General)</label>
                <input type="text" name="category" class="form-control" value="General" required>
            </div>
            <div class="form-group">
                <label class="form-label">Pertanyaan (Question)</label>
                <input type="text" name="question" class="form-control" placeholder="Tuliskan pertanyaan pelanggan..." required>
            </div>
            <div class="form-group">
                <label class="form-label">Jawaban (Answer)</label>
                <textarea name="answer" class="form-control" rows="4" placeholder="Tuliskan jawaban lengkap..." required></textarea>
            </div>
            <div class="form-group">
                <label style="display:flex; align-items:center; gap:0.5rem; cursor:pointer;">
                    <input type="checkbox" name="is_featured_home" value="1" checked>
                    Tampilkan juga di Section FAQ Halaman Home
                </label>
            </div>
            <button type="submit" class="btn btn-primary">Tambah FAQ</button>
        </form>
    </div>

    {{-- PENGATURAN HALAMAN FAQ PUBLIK --}}
    @if($page)
    @php $fContent = $page->content_json ?? []; @endphp
    <div class="card">
        <div class="card-header">
            <div class="card-title">Pengaturan Tampilan Halaman FAQ</div>
        </div>
        <form action="{{ route('admin.seo.update', $page) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <input type="hidden" name="title" value="{{ $page->title }}">
            <input type="hidden" name="slug" value="{{ $page->slug }}">
            <input type="hidden" name="meta_title" value="{{ $page->meta_title }}">
            <input type="hidden" name="meta_description" value="{{ $page->meta_description }}">
            <input type="hidden" name="navbar_variant" value="{{ $page->navbar_variant }}">
            <input type="hidden" name="footer_variant" value="{{ $page->footer_variant }}">
            <div class="grid-2">
                <div class="form-group">
                    <label class="form-label">Nomor Section</label>
                    <input type="text" name="content[section_number]" class="form-control" value="{{ $fContent['section_number'] ?? '01' }}">
                </div>
                <div class="form-group">
                    <label class="form-label">Label Section</label>
                    <input type="text" name="content[section_label]" class="form-control" value="{{ $fContent['section_label'] ?? 'FAQs' }}">
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">Headline Utama Halaman FAQ</label>
                <input type="text" name="content[hero_heading]" class="form-control" value="{{ $fContent['hero_heading'] ?? 'Answers to Your Frequently Asked Questions' }}">
            </div>
            <div class="form-group">
                <label class="form-label">Ganti Foto Samping FAQ (Auto-WebP)</label>
                <input type="file" name="faq_side_image_file" class="form-control" accept="image/*">
            </div>
            <button type="submit" class="btn btn-primary">Simpan Header Halaman FAQ</button>
        </form>
    </div>
    @endif
</div>

<div class="card">
    <div class="card-header">
        <div>
            <div class="card-title">Daftar Pertanyaan FAQ — Tarik (Drag & Drop) Ikon &#9776; untuk Mengatur Urutan</div>
            <div class="form-hint">Perubahan urutan melalui Drag & Drop akan langsung tersimpan secara real-time ke halaman publik.</div>
        </div>
        <span id="faq-reorder-status" class="badge badge-success" style="display:none;">Urutan FAQ Tersimpan!</span>
    </div>

    <div id="faq-sortable-list" style="display:flex; flex-direction:column; gap:1rem;">
        @foreach($faqs as $faq)
        <div data-id="{{ $faq->id }}" style="border:1px solid var(--border); border-radius:10px; padding:1rem; background:#faf9f6; display:flex; align-items:flex-start; gap:0.75rem;">
            <div class="drag-handle" title="Tarik ke atas/bawah untuk mengubah urutan" style="padding-top:0.4rem; font-size:22px;">&#9776;</div>
            <div style="flex:1;">
                <form action="{{ route('admin.faqs.update', $faq) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="grid-3">
                        <div class="form-group" style="margin-bottom:0.6rem;">
                            <label class="form-label">Kategori</label>
                            <input type="text" name="category" class="form-control" value="{{ $faq->category }}">
                        </div>
                        <div class="form-group" style="margin-bottom:0.6rem; grid-column: span 2;">
                            <label class="form-label">Pertanyaan</label>
                            <input type="text" name="question" class="form-control" value="{{ $faq->question }}">
                        </div>
                    </div>
                    <div class="form-group" style="margin-bottom:0.6rem;">
                        <label class="form-label">Jawaban</label>
                        <textarea name="answer" class="form-control" rows="2">{{ $faq->answer }}</textarea>
                    </div>
                    <div style="display:flex; align-items:center; justify-content:space-between;">
                        <div style="display:flex; gap:1.5rem;">
                            <label style="display:flex; align-items:center; gap:0.4rem;">
                                <input type="checkbox" name="is_active" value="1" {{ $faq->is_active ? 'checked' : '' }}> Aktif
                            </label>
                            <label style="display:flex; align-items:center; gap:0.4rem;">
                                <input type="checkbox" name="is_featured_home" value="1" {{ $faq->is_featured_home ? 'checked' : '' }}> Tampil di Home
                            </label>
                        </div>
                        <div>
                            <button type="submit" class="btn btn-secondary btn-sm">Simpan Perubahan</button>
                        </div>
                    </div>
                </form>
            </div>
            <div>
                <form action="{{ route('admin.faqs.delete', $faq) }}" method="POST" onsubmit="return confirm('Hapus FAQ ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                </form>
            </div>
        </div>
        @endforeach
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const list = document.getElementById('faq-sortable-list');
    if (list && typeof Sortable !== 'undefined') {
        Sortable.create(list, {
            handle: '.drag-handle',
            animation: 150,
            onEnd: function () {
                const order = Array.from(list.querySelectorAll('[data-id]')).map(el => el.getAttribute('data-id'));
                fetch('{{ route("admin.faqs.reorder") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({ order })
                }).then(() => {
                    const st = document.getElementById('faq-reorder-status');
                    st.style.display = 'inline-block';
                    setTimeout(() => st.style.display = 'none', 2200);
                });
            }
        });
    }
});
</script>
@endpush
@endsection
