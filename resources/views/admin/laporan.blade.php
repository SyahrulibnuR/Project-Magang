@extends('admin.layout')

@section('title', 'Laporan Pengaduan')
@section('heading', 'Laporan Pengaduan')
@section('subtitle', 'Rekap status terkini berdasarkan tanggal masuk pengaduan.')

@push('styles')
<style>
    .filters, .metric { display:flex; align-items:center; gap:14px; }
    .filters { flex-wrap:wrap; align-items:end; margin-bottom:26px; }
    .filters label { display:grid; gap:8px; flex:1; color:#345675; font-size:12px; font-weight:600; }
    .filters input, .filters button, .filters a {
        border:1px solid #dbe6f2; border-radius:9px; padding:0 15px; height:41px;
        display:flex; align-items:center; gap:8px; color:#345675; background:white;
        font-size:13px; text-decoration:none; cursor:pointer;
    }
    .filters button[type=submit] { background:#206bd5; color:white; }
    .filters :is(button,a,input):hover { border-color:#206bd5; }
    .filters .error { width:100%; color:#b42318; font-size:13px; }
    .report-heading { flex-wrap:wrap; gap:8px; }
    .report-heading span { color:#526e89; font-size:13px; }
    .metric { padding:16px; }
    .metric h2 { margin:0; }
    .metric .stat-icon { flex-shrink:0; }
    .metric .gray { color:#58718a; background:#edf2f7; }
    .report-stats { grid-template-columns:repeat(auto-fit,minmax(150px,1fr)); gap:12px; }
    .report-table :is(th,td) { font-size:13px; color:#47637f; }
    .report-table :is(th,td):not(:first-child) { text-align:right; }
    .report-table tfoot td, .report-table td:last-child { color:#25496d; font-weight:700; }
    .report-table tfoot { background:#f0f6ff; }
    .report-table td:first-child { min-width:150px; }
    .report-table progress { display:block; width:100%; height:8px; margin-top:6px; accent-color:#2676dd; }
    @media screen and (max-width: 700px) {
        .report-stats { grid-template-columns:repeat(2,minmax(0,1fr)); }
        .metric:first-child { grid-column:1 / -1; }
        .metric { padding:12px; gap:8px; }
        .filters label { min-width:130px; }
        .filters input { width:100%; min-width:0; padding:0 8px; }
    }
    @media print {
        .sidebar,.mobile-toggle,.top-right,.filters { display:none; }
        .main { margin:0; padding:0; }
        .report-stats { display:none; }
        .table-panel { overflow:visible; padding:0; }
        .report-table :is(th,td) { padding:8px; font-size:10pt; }
        tr { break-inside:avoid; }
    }
</style>
@endpush

@section('content')
    <form class="panel filters" method="get" action="{{ route('admin.laporan.index') }}">
        <label>Tanggal mulai
            <input type="date" name="mulai" value="{{ old('mulai', $start?->toDateString()) }}">
        </label>
        <label>Tanggal akhir
            <input type="date" name="akhir" value="{{ old('akhir', $end?->toDateString()) }}">
        </label>
        <button type="submit"><i class="fa-solid fa-filter"></i>Terapkan</button>
        <a href="{{ route('admin.laporan.index') }}">Reset</a>
        <button type="button" onclick="window.print()"><i class="fa-solid fa-print"></i>Cetak / PDF</button>
        @if ($errors->any())
            <p class="error" role="alert">{{ $errors->first() }}</p>
        @endif
    </form>

    <div class="section-heading report-heading">
        <h3>Ringkasan Pengaduan</h3>
        <span>
            @if ($start && $end)
                {{ $start->format('d/m/Y') }} – {{ $end->format('d/m/Y') }}
            @elseif ($start)
                Sejak {{ $start->format('d/m/Y') }}
            @elseif ($end)
                Sampai {{ $end->format('d/m/Y') }}
            @else
                Semua periode
            @endif
        </span>
    </div>

    @php
        $icons = [
            'Total' => ['blue', 'envelope'],
            'Baru' => ['orange', 'clock'],
            'Diproses' => ['purple', 'spinner'],
            'Selesai' => ['green', 'circle-check'],
            'Ditutup' => ['gray', 'box-archive'],
        ];
    @endphp
    <section class="stats report-stats">
        @foreach ($icons as $label => [$color, $icon])
            <div class="stat-card metric">
                <div class="stat-icon {{ $color }}"><i class="fa-solid fa-{{ $icon }}"></i></div>
                <div>
                    <h2>{{ $label === 'Total' ? $totals->sum() : $totals->get($label, 0) }}</h2>
                    <p>{{ $label }}</p>
                </div>
            </div>
        @endforeach
    </section>

    <section class="table-panel">
        <div class="section-heading report-heading">
            <h3>Rekap per Kategori</h3>
            <span>{{ $categories->count() }} kategori</span>
        </div>
        @if ($categories->isEmpty())
            <p class="empty-state">Tidak ada pengaduan pada periode ini.</p>
        @else
            <table class="report-table">
                <thead>
                    <tr>
                        <th>Kategori</th>
                        @foreach ($statuses as $status)
                            <th>{{ $status }}</th>
                        @endforeach
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($categories as $category => $counts)
                        <tr>
                            <td>
                                {{ $category }}
                                <progress aria-label="Jumlah {{ $category }} dari seluruh pengaduan" value="{{ $counts->sum() }}" max="{{ $totals->sum() }}"></progress>
                            </td>
                            @foreach ($statuses as $status)
                                <td>{{ $counts->get($status, 0) }}</td>
                            @endforeach
                            <td>{{ $counts->sum() }}</td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <td>Total</td>
                        @foreach ($statuses as $status)
                            <td>{{ $totals->get($status, 0) }}</td>
                        @endforeach
                        <td>{{ $totals->sum() }}</td>
                    </tr>
                </tfoot>
            </table>
        @endif
    </section>
@endsection
