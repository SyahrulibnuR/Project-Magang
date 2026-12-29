@extends('admin.layout')

@section('title', 'Admin Dashboard')
@section('heading', 'Dashboard Admin')
@section('subtitle', 'Selamat datang di pusat pengelolaan SM Customer Care.')

@push('head')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
@endpush

@section('content')
        <section class="welcome">
            <div>
                <h2>Halo, {{ auth()->user()->name ?? 'Administrator' }}! 👋</h2>
                <p>Kelola pengaduan dan layanan pelanggan Suara Merdeka melalui dashboard ini.</p>
            </div>

            <div class="welcome-icon">
                <i class="fa-solid fa-headset"></i>
            </div>
        </section>


        <div class="section-heading">
            <h3>Ringkasan Pengaduan</h3>
            <span>Data terhubung dengan database</span>
        </div>


        <section class="stats">

            <div class="stat-card">
                <div class="stat-top">
                    <div class="stat-icon blue">
                        <i class="fa-solid fa-envelope"></i>
                    </div>
                    <i class="fa-solid fa-ellipsis" style="color:#b4c7d9"></i>
                </div>
                <h2>{{ $totalComplaints }}</h2>
                <p>Total Pengaduan</p>
            </div>

            <div class="stat-card">
                <div class="stat-top">
                    <div class="stat-icon orange">
                        <i class="fa-solid fa-clock"></i>
                    </div>
                    <i class="fa-solid fa-ellipsis" style="color:#b4c7d9"></i>
                </div>
                <h2>{{ $newComplaints }}</h2>
                <p>Pengaduan Baru</p>
            </div>

            <div class="stat-card">
                <div class="stat-top">
                    <div class="stat-icon purple">
                        <i class="fa-solid fa-spinner"></i>
                    </div>
                    <i class="fa-solid fa-ellipsis" style="color:#b4c7d9"></i>
                </div>
                <h2>{{ $processingComplaints }}</h2>
                <p>Sedang Diproses</p>
            </div>

            <div class="stat-card">
                <div class="stat-top">
                    <div class="stat-icon green">
                        <i class="fa-solid fa-circle-check"></i>
                    </div>
                    <i class="fa-solid fa-ellipsis" style="color:#b4c7d9"></i>
                </div>
                <h2>{{ $completedComplaints }}</h2>
                <p>Pengaduan Selesai</p>
            </div>

        </section>


        <section class="content-grid">

            <div class="panel">
                <div class="section-heading">
                    <h3>Statistik Pengaduan</h3>
                    <span>Tahun {{ now()->year }}</span>
                </div>

                <div class="chart-container">
                    <canvas id="complaintChart"></canvas>
                </div>
            </div>


            <div class="panel">
                <div class="section-heading">
                    <h3>Aktivitas Terbaru</h3>
                    <span>Pengaduan pelanggan</span>
                </div>

                @forelse ($latestComplaints->take(3) as $complaint)
                    <div class="activity-item">
                        <div class="activity-icon">
                            <i class="fa-solid fa-envelope"></i>
                        </div>

                        <div>
                            <strong>Pengaduan baru masuk</strong>
                            <small>
                                {{ $complaint->ticket_number }}
                                -
                                {{ $complaint->created_at->diffForHumans() }}
                            </small>
                        </div>
                    </div>
                @empty
                    <div class="empty-state">
                        <i class="fa-regular fa-bell-slash"></i>
                        <p>Belum ada aktivitas pengaduan.</p>
                    </div>
                @endforelse

            </div>

        </section>


        <section class="table-panel">

            <div class="section-heading">
                <h3>Pengaduan Terbaru</h3>
                <span>Data pengaduan pelanggan</span>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>NO</th>
                        <th>ID PENGADUAN</th>
                        <th>NAMA PELANGGAN</th>
                        <th>TANGGAL</th>
                        <th>STATUS</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($latestComplaints as $index => $complaint)
                        <tr>
                            <td>{{ $index + 1 }}</td>

                            <td>
                                {{ $complaint->ticket_number }}
                            </td>

                            <td>
                                {{ $complaint->user->name ?? 'Pengguna tidak ditemukan' }}
                            </td>

                            <td>
                                {{ $complaint->created_at->format('d/m/Y') }}
                            </td>

                            <td>
                                @php
                                    $statusClass = match($complaint->status) {
                                        'Diproses' => 'status-diproses',
                                        'Selesai' => 'status-selesai',
                                        'Ditutup' => 'status-ditutup',
                                        default => ''
                                    };
                                @endphp

                                <span class="status {{ $statusClass }}">
                                    {{ $complaint->status }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5">
                                <div class="empty-state">
                                    <i class="fa-regular fa-folder-open"></i>
                                    <p>Belum ada data pengaduan.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

        </section>

@endsection

@push('scripts')
    <script>
        const chartCanvas = document.getElementById('complaintChart');

        new Chart(chartCanvas, {
            type: 'line',

            data: {
                labels: [
                    'Jan', 'Feb', 'Mar', 'Apr',
                    'Mei', 'Jun', 'Jul', 'Agu',
                    'Sep', 'Okt', 'Nov', 'Des'
                ],

                datasets: [{
                    label: 'Jumlah Pengaduan',
                    data: @json($monthlyComplaintData),

                    borderColor: '#398bdc',
                    backgroundColor: 'rgba(57,139,220,0.12)',
                    fill: true,
                    tension: 0.4,
                    borderWidth: 3,
                    pointRadius: 4,
                    pointBackgroundColor: '#398bdc'
                }]
            },

            options: {
                responsive: true,
                maintainAspectRatio: false,

                plugins: {
                    legend: {
                        display: false
                    }
                },

                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            precision: 0
                        },
                        grid: {
                            color: '#f0f4f8'
                        }
                    },

                    x: {
                        grid: {
                            display: false
                        }
                    }
                }
            }
        });
    </script>
@endpush
