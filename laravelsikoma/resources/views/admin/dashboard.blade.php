@extends('admin.template')
@section('content')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        #statusChart {
            max-width: 250px;
            max-height: 250px;
            margin: auto;
        }
    </style>

    <div class="row">
        <div class="col-lg-6 col-md-12">
            <div class="white-box analytics-info">
                <h3 class="box-title">Laporan Konservasi</h3>
                <ul class="list-inline two-part d-flex align-items-center mb-0">
                    <li>
                        <i class="fas fa-file-lines text-primary fa-2x ms-1"></i>
                    </li>
                    <li class="ms-auto"><span class="counter text-primary">{{ $laporan->count() }}</span></li>
                </ul>
                <p class="mb-0 mt-3">Jumlah Laporan Kegiatan</p>
            </div>
        </div>
        <div class="col-lg-6 col-md-12">
            <div class="white-box ">
                <h3 class="box-title">Status Laporan</h3>
                <canvas id="statusChart"></canvas>
            </div>
        </div>
    </div>

    <div class="row mt-4">
        <div class="col-12">
            <div class="white-box">
                <h3 class="box-title">Pelaporan Kegiatan</h3>
                <canvas id="pelaporanKegiatan" height="100"></canvas>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const ctx = document.getElementById('statusChart').getContext('2d');
            new Chart(ctx, {
                type: 'pie',
                data: {
                    labels: ['Disetujui', 'Ditolak'],
                    datasets: [{
                        data: [{{ $laporanDisetujui }}, {{ $laporanDitolak }}],
                        backgroundColor: [
                            'rgba(54, 162, 235, 0.7)', // biru
                            'rgba(255, 99, 132, 0.7)' // merah
                        ],
                        borderColor: [
                            'rgba(54, 162, 235, 1)',
                            'rgba(255, 99, 132, 1)'
                        ],
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: {
                            position: 'right', // pindah legend ke kanan
                            labels: {
                                usePointStyle: true, // bulat kecil di samping teks
                                padding: 20
                            }
                        }
                    }
                }
            });
        });
    </script>


    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const ctx = document.getElementById('pelaporanKegiatan').getContext('2d');
            new Chart(ctx, {
                type: 'bar', // bisa diganti 'pie', 'doughnut', 'line'
                data: {
                    labels: {!! json_encode($laporanPerDaerah->keys()) !!},
                    datasets: [{
                        label: 'Jumlah Laporan',
                        data: {!! json_encode($laporanPerDaerah->values()) !!},
                        backgroundColor: [
                            'rgba(255, 99, 132, 0.7)',
                            'rgba(54, 162, 235, 0.7)',
                            'rgba(255, 206, 86, 0.7)',
                            'rgba(75, 192, 192, 0.7)',
                            'rgba(153, 102, 255, 0.7)',
                            'rgba(255, 159, 64, 0.7)'
                        ],
                        borderColor: [
                            'rgba(255, 99, 132, 1)',
                            'rgba(54, 162, 235, 1)',
                            'rgba(255, 206, 86, 1)',
                            'rgba(75, 192, 192, 1)',
                            'rgba(153, 102, 255, 1)',
                            'rgba(255, 159, 64, 1)'
                        ],
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: {
                            position: 'top'
                        },
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                stepSize: 1
                            }
                        }
                    }
                }
            });
        });
    </script>
@endsection
