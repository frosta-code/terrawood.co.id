@extends('layouts.admin')
@section('title', 'Dashboard CMS & Analytics')
@section('header', 'Dashboard Dynamic CMS & Statistik Trafik Terrawood')

@section('content')
@php
    $totalClicks = $stats['free_consultation_total'] + $stats['get_in_touch_total'];
    $convRate = $stats['traffic_total'] > 0
        ? round(($totalClicks / $stats['traffic_total']) * 100, 1)
        : 0;
@endphp

{{-- ROW 1: TRAFFIC & WHATSAPP CLICK ANALYTICS CARDS --}}
<div class="grid-4" style="margin-bottom: 1.25rem;">
    <div class="card" style="margin-bottom:0; border-left: 4px solid #2563eb;">
        <div style="display:flex; justify-content:space-between; align-items:center;">
            <div style="font-size:12px; color:var(--muted); font-weight:700; text-transform:uppercase;">Total Trafik (Page Views)</div>
            <span style="background:#dbeafe; color:#1d4ed8; padding:2px 8px; border-radius:999px; font-size:11px; font-weight:700;">+{{ number_format($stats['traffic_today']) }} hari ini</span>
        </div>
        <div style="font-size:2rem; font-weight:800; margin:0.35rem 0; color:#0f172a;">{{ number_format($stats['traffic_total']) }}</div>
        <div style="font-size:12px; color:var(--muted);">
            Pengunjung Unik: <strong>{{ number_format($stats['visitors_total']) }}</strong> ({{ number_format($stats['visitors_today']) }} hari ini)
        </div>
    </div>

    <div class="card" style="margin-bottom:0; border-left: 4px solid #c27803;">
        <div style="display:flex; justify-content:space-between; align-items:center;">
            <div style="font-size:12px; color:var(--muted); font-weight:700; text-transform:uppercase;">Klik "Free Consultation"</div>
            <span style="background:#fef3c7; color:#b45309; padding:2px 8px; border-radius:999px; font-size:11px; font-weight:700;">+{{ number_format($stats['free_consultation_today']) }} hari ini</span>
        </div>
        <div style="font-size:2rem; font-weight:800; margin:0.35rem 0; color:#0f172a;">{{ number_format($stats['free_consultation_total']) }}</div>
        <div style="font-size:12px; color:var(--muted);">
            Tombol CTA Kanan Atas Navbar (Direct WA)
        </div>
    </div>

    <div class="card" style="margin-bottom:0; border-left: 4px solid #16a34a;">
        <div style="display:flex; justify-content:space-between; align-items:center;">
            <div style="font-size:12px; color:var(--muted); font-weight:700; text-transform:uppercase;">Klik "Get in touch"</div>
            <span style="background:#dcfce7; color:#15803d; padding:2px 8px; border-radius:999px; font-size:11px; font-weight:700;">+{{ number_format($stats['get_in_touch_today']) }} hari ini</span>
        </div>
        <div style="font-size:2rem; font-weight:800; margin:0.35rem 0; color:#0f172a;">{{ number_format($stats['get_in_touch_total']) }}</div>
        <div style="font-size:12px; color:var(--muted);">
            Floating Badge WhatsApp Pojok Kanan Bawah
        </div>
    </div>

    <div class="card" style="margin-bottom:0; border-left: 4px solid #7c3aed;">
        <div style="display:flex; justify-content:space-between; align-items:center;">
            <div style="font-size:12px; color:var(--muted); font-weight:700; text-transform:uppercase;">Total Interaksi & Rasio Klik</div>
            <span style="background:#f3e8ff; color:#6d28d9; padding:2px 8px; border-radius:999px; font-size:11px; font-weight:700;">CTR {{ $convRate }}%</span>
        </div>
        <div style="font-size:2rem; font-weight:800; margin:0.35rem 0; color:#0f172a;">{{ number_format($totalClicks) }} <span style="font-size:13px; font-weight:500; color:var(--muted);">klik WA</span></div>
        <div style="font-size:12px; color:var(--muted);">
            Form Contact Us: <strong>{{ number_format($stats['messages_total']) }}</strong> pesan masuk
        </div>
    </div>
</div>

{{-- ROW 2: INTERACTIVE CHARTS (TRAFFIC + CTA CLICKS) --}}
<div style="display:grid; grid-template-columns: 2fr 1fr; gap: 1.5rem; margin-bottom: 1.5rem;">
    <div class="card" style="margin-bottom:0;">
        <div class="card-header" style="flex-wrap:wrap; gap:0.75rem;">
            <div>
                <div class="card-title">Grafik Trafik Kunjungan & Klik Tombol WhatsApp</div>
                <div style="font-size:12px; color:var(--muted); margin-top:2px;">Memantau jumlah Page Views, Pengunjung Unik, Klik "Free Consultation", dan Klik "Get in touch" secara real-time</div>
            </div>
            <div style="display:flex; gap:0.4rem; align-items:center;">
                <button type="button" class="btn btn-secondary btn-sm period-btn" data-days="7" onclick="updateChartPeriod(7)">7 Hari</button>
                <button type="button" class="btn btn-primary btn-sm period-btn" data-days="14" onclick="updateChartPeriod(14)">14 Hari</button>
                <button type="button" class="btn btn-secondary btn-sm period-btn" data-days="30" onclick="updateChartPeriod(30)">30 Hari</button>
            </div>
        </div>
        <div style="position:relative; height: 310px; width: 100%;">
            <canvas id="trafficAndClickChart"></canvas>
        </div>
    </div>

    <div class="card" style="margin-bottom:0; display:flex; flex-direction:column; justify-content:space-between;">
        <div>
            <div class="card-header">
                <div>
                    <div class="card-title">Perbandingan Klik CTA & Leads</div>
                    <div style="font-size:12px; color:var(--muted); margin-top:2px;">Proporsi interaksi tombol WA & Form</div>
                </div>
                <form action="{{ route('admin.analytics.reset') }}" method="POST" onsubmit="return confirm('Reset seluruh angka statistik trafik & klik kembali ke 0?')">
                    @csrf
                    <button type="submit" class="btn btn-secondary btn-sm" style="font-size:11px; padding:0.3rem 0.6rem;" title="Reset angka statistik ke 0">Reset Data</button>
                </form>
            </div>
            <div style="position:relative; height: 195px; width: 100%; display:flex; align-items:center; justify-content:center;">
                <canvas id="ctaComparisonChart"></canvas>
            </div>
        </div>

        <div style="margin-top:1rem; border-top:1px solid var(--border); padding-top:0.85rem; font-size:12.5px;">
            <div style="display:flex; justify-content:space-between; margin-bottom:0.4rem;">
                <span><span style="display:inline-block;width:10px;height:10px;border-radius:50%;background:#c27803;margin-right:6px;"></span>Tombol <strong>Free Consultation</strong></span>
                <strong>{{ number_format($stats['free_consultation_total']) }} klik</strong>
            </div>
            <div style="display:flex; justify-content:space-between; margin-bottom:0.4rem;">
                <span><span style="display:inline-block;width:10px;height:10px;border-radius:50%;background:#16a34a;margin-right:6px;"></span>Badge <strong>Get in touch (WA)</strong></span>
                <strong>{{ number_format($stats['get_in_touch_total']) }} klik</strong>
            </div>
            <div style="display:flex; justify-content:space-between;">
                <span><span style="display:inline-block;width:10px;height:10px;border-radius:50%;background:#7c3aed;margin-right:6px;"></span>Form <strong>Contact Us</strong></span>
                <strong>{{ number_format($stats['messages_total']) }} pesan</strong>
            </div>
        </div>
    </div>
</div>

{{-- ROW 3: CMS OVERVIEW CARDS --}}
<div class="grid-4" style="margin-bottom: 1.5rem;">
    <div class="card" style="margin-bottom:0;">
        <div style="font-size:12px; color:var(--muted); font-weight:600; text-transform:uppercase;">Master Produk</div>
        <div style="font-size:1.75rem; font-weight:700; margin:0.35rem 0;">{{ $stats['products_total'] }}</div>
        <div style="font-size:12px; color:var(--muted);">
            <span class="badge badge-success">{{ $stats['products_published'] }} Published</span>
            <span class="badge badge-dark">{{ $stats['products_draft'] }} Draft</span>
        </div>
    </div>
    <div class="card" style="margin-bottom:0;">
        <div style="font-size:12px; color:var(--muted); font-weight:600; text-transform:uppercase;">Home Sections Aktif</div>
        <div style="font-size:1.75rem; font-weight:700; margin:0.35rem 0;">{{ $stats['home_sections_active'] }} / {{ $stats['home_sections_total'] }}</div>
        <div style="font-size:12px;"><a href="{{ route('admin.home') }}" style="color:var(--accent); font-weight:600;">Atur Switch Visibilitas &rarr;</a></div>
    </div>
    <div class="card" style="margin-bottom:0;">
        <div style="font-size:12px; color:var(--muted); font-weight:600; text-transform:uppercase;">Master Data FAQ</div>
        <div style="font-size:1.75rem; font-weight:700; margin:0.35rem 0;">{{ $stats['faqs_total'] }}</div>
        <div style="font-size:12px;"><a href="{{ route('admin.faqs') }}" style="color:var(--accent); font-weight:600;">Urutkan Drag & Drop &rarr;</a></div>
    </div>
    <div class="card" style="margin-bottom:0;">
        <div style="font-size:12px; color:var(--muted); font-weight:600; text-transform:uppercase;">Inbox Contact Us</div>
        <div style="font-size:1.75rem; font-weight:700; margin:0.35rem 0;">{{ $stats['messages_unread'] }} <span style="font-size:1rem; font-weight:400; color:var(--muted);">belum dibaca</span></div>
        <div style="font-size:12px;"><a href="{{ route('admin.messages') }}" style="color:var(--accent); font-weight:600;">Buka Modul Inbox ({{ $stats['messages_total'] }}) &rarr;</a></div>
    </div>
</div>

{{-- ROW 4: HOME SECTION VISIBILITY & RECENT INBOX --}}
<div class="grid-2">
    <div class="card">
        <div class="card-header">
            <div class="card-title">Status Section Halaman Home (Visibility Toggles)</div>
            <a href="{{ route('admin.home') }}" class="btn btn-secondary btn-sm">Buka Home Builder</a>
        </div>
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Section</th>
                    <th>Judul Saat Ini</th>
                    <th>Visibilitas</th>
                </tr>
            </thead>
            <tbody>
                @foreach($homeSections as $sec)
                <tr>
                    <td><strong>{{ $sec->section_number }}</strong></td>
                    <td>{{ $sec->section_label }}</td>
                    <td>{{ \Illuminate\Support\Str::limit(strip_tags($sec->title), 36) }}</td>
                    <td>
                        <form action="{{ route('admin.home.sections.toggle', $sec) }}" method="POST" style="display:inline;">
                            @csrf
                            <label class="switch" title="Klik untuk Aktifkan/Nonaktifkan Section">
                                <input type="checkbox" onchange="this.form.submit()" {{ $sec->is_visible ? 'checked' : '' }}>
                                <span class="slider"></span>
                            </label>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="card">
        <div class="card-header">
            <div class="card-title">Leads / Pesan Terbaru (Contact Us)</div>
            <a href="{{ route('admin.messages') }}" class="btn btn-secondary btn-sm">Semua Pesan</a>
        </div>
        @if($recentMessages->isEmpty())
            <p style="color:var(--muted); padding:1rem 0;">Belum ada pesan masuk dari pengunjung.</p>
        @else
            <table>
                <thead>
                    <tr>
                        <th>Pengirim</th>
                        <th>Pesan</th>
                        <th>Waktu</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($recentMessages as $m)
                    <tr>
                        <td>
                            <strong>{{ $m->name }}</strong><br>
                            <span style="font-size:12px; color:var(--muted);">{{ $m->email }}</span>
                        </td>
                        <td>{{ \Illuminate\Support\Str::limit($m->message, 45) }}</td>
                        <td style="font-size:12px; color:var(--muted);">{{ $m->created_at->diffForHumans() }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
    const fullSeries = @json($chartSeries);
    let mainChart = null;

    function getSlicedData(days) {
        const total = fullSeries.labels.length;
        const start = Math.max(0, total - days);
        return {
            labels: fullSeries.labels.slice(start),
            page_views: fullSeries.page_views.slice(start),
            unique_visitors: fullSeries.unique_visitors.slice(start),
            click_free_consultation: fullSeries.click_free_consultation.slice(start),
            click_get_in_touch: fullSeries.click_get_in_touch.slice(start),
        };
    }

    function initCharts() {
        const ctxMain = document.getElementById('trafficAndClickChart').getContext('2d');
        const initial = getSlicedData(14);

        mainChart = new Chart(ctxMain, {
            type: 'line',
            data: {
                labels: initial.labels,
                datasets: [
                    {
                        label: 'Trafik (Page Views)',
                        data: initial.page_views,
                        borderColor: '#2563eb',
                        backgroundColor: 'rgba(37, 99, 235, 0.10)',
                        borderWidth: 2.5,
                        tension: 0.35,
                        fill: true,
                        pointRadius: 3,
                        pointHoverRadius: 5
                    },
                    {
                        label: 'Pengunjung Unik',
                        data: initial.unique_visitors,
                        borderColor: '#64748b',
                        backgroundColor: 'transparent',
                        borderDash: [5, 4],
                        borderWidth: 2,
                        tension: 0.35,
                        fill: false,
                        pointRadius: 2.5
                    },
                    {
                        label: 'Klik "Free Consultation"',
                        data: initial.click_free_consultation,
                        borderColor: '#c27803',
                        backgroundColor: 'rgba(194, 120, 3, 0.15)',
                        borderWidth: 2.5,
                        tension: 0.35,
                        fill: false,
                        pointRadius: 4,
                        pointHoverRadius: 6
                    },
                    {
                        label: 'Klik "Get in touch" (WA)',
                        data: initial.click_get_in_touch,
                        borderColor: '#16a34a',
                        backgroundColor: 'rgba(22, 163, 74, 0.15)',
                        borderWidth: 2.5,
                        tension: 0.35,
                        fill: false,
                        pointRadius: 4,
                        pointHoverRadius: 6
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: {
                    mode: 'index',
                    intersect: false
                },
                plugins: {
                    legend: {
                        position: 'top',
                        labels: {
                            usePointStyle: true,
                            boxWidth: 8,
                            font: { size: 12, family: "'Inter', sans-serif" }
                        }
                    },
                    tooltip: {
                        backgroundColor: '#0f172a',
                        padding: 10,
                        cornerRadius: 6
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: { precision: 0 },
                        grid: { color: 'rgba(226, 232, 240, 0.7)' }
                    },
                    x: {
                        grid: { display: false }
                    }
                }
            }
        });

        // Doughnut comparison chart
        const ctxPie = document.getElementById('ctaComparisonChart').getContext('2d');
        const freeConsTotal = {{ (int) $stats['free_consultation_total'] }};
        const getInTouchTotal = {{ (int) $stats['get_in_touch_total'] }};
        const formMessagesTotal = {{ (int) $stats['messages_total'] }};
        const hasAnyData = (freeConsTotal + getInTouchTotal + formMessagesTotal) > 0;

        new Chart(ctxPie, {
            type: 'doughnut',
            data: {
                labels: ['Klik Free Consultation', 'Klik Get in touch (WA)', 'Form Contact Us'],
                datasets: [{
                    data: hasAnyData ? [freeConsTotal, getInTouchTotal, formMessagesTotal] : [1, 1, 1],
                    backgroundColor: ['#c27803', '#16a34a', '#7c3aed'],
                    borderWidth: 2,
                    borderColor: '#ffffff',
                    hoverOffset: 6
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '64%',
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        callbacks: {
                            label: function(ctx) {
                                if (!hasAnyData) return ctx.label + ': 0';
                                return ctx.label + ': ' + ctx.parsed;
                            }
                        }
                    }
                }
            }
        });
    }

    function updateChartPeriod(days) {
        document.querySelectorAll('.period-btn').forEach(btn => {
            if (parseInt(btn.getAttribute('data-days')) === days) {
                btn.classList.remove('btn-secondary');
                btn.classList.add('btn-primary');
            } else {
                btn.classList.remove('btn-primary');
                btn.classList.add('btn-secondary');
            }
        });

        const sliced = getSlicedData(days);
        mainChart.data.labels = sliced.labels;
        mainChart.data.datasets[0].data = sliced.page_views;
        mainChart.data.datasets[1].data = sliced.unique_visitors;
        mainChart.data.datasets[2].data = sliced.click_free_consultation;
        mainChart.data.datasets[3].data = sliced.click_get_in_touch;
        mainChart.update();
    }

    document.addEventListener('DOMContentLoaded', initCharts);
</script>
@endpush
