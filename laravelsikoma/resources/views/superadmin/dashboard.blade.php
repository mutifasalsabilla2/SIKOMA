@extends('superadmin.template')
@section('content')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <div class="row justify-content-center">
        <div class="col-lg-4 col-md-12">
            <div class="white-box analytics-info">
                <h3 class="box-title">Pelaporan Konservasi</h3>
                <ul class="list-inline two-part d-flex align-items-center mb-0">
                    <li>
                        <i class="fas fa-book text-primary fa-2x"></i>
                    </li>
                    <li class="ms-auto"><span class="counter text-primary">{{ $laporanTerakhir }}</span></li>
                </ul>
                <p class="mb-0 mt-3">Bulan ini</p>
            </div>
        </div>
        <div class="col-lg-4 col-md-12">
            <div class="white-box analytics-info">
                <h3 class="box-title">Pelaporan Konservasi</h3>
                <ul class="list-inline two-part d-flex align-items-center mb-0">
                    <li>
                        <i class="fas fa-check text-success fa-2x"></i>
                    </li>
                    <li class="ms-auto"><span class="counter text-success">{{ $laporanDisetujui }}</span></li>
                </ul>
                <p class="mb-0 mt-3">Laporan Konservasi Disetujui</p>
            </div>
        </div>
        <div class="col-lg-4 col-md-12">
            <div class="white-box analytics-info">
                <h3 class="box-title">Feedback</h3>
                <ul class="list-inline two-part d-flex align-items-center mb-0">
                    <li>
                        <i class="fas fa-file-lines text-warning fa-2x"></i>
                    </li>
                    <li class="ms-auto"><span class="counter text-warning">{{ $customer }}</span></li>
                </ul>
                <p class="mb-0 mt-3">Standar Pelayanan</p>
            </div>
        </div>
    </div>

    <div class="row mt-4">
        <div class="col-lg-7">
            <div class="white-box">
                <h3 class="box-title">Laporan Tahun {{ date('Y') }}</h3>
                <canvas id="laporanTahunanChart" height="200"></canvas>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="white-box">
                <h3 class="box-title">Daerah</h3>
                <table class="table table-borderless">
                    <thead>
                        <tr>
                            <th>Daerah Konservasi</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($daerah as $item)
                            <tr>
                                <td class="text-dark">{{ $item }}</td>
                                <td class="text-center">
                                    <a href="{{ route('superadmin.laporanKonservasi.index', ['daerah' => $item]) }}"
                                        class="btn btn-outline-success rounded-pill btn-sm px-3">View</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="2" class="text-center">Belum ada data</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        const ctx = document.getElementById('laporanTahunanChart').getContext('2d');

        const bulanLabels = [
            'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun',
            'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'
        ];

        const dataLaporan = @json($laporanTahunan);

        // Map data dari Laravel ke array per bulan
        const dataset = bulanLabels.map((_, index) => dataLaporan[index + 1] ?? 0);

        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: bulanLabels,
                datasets: [{
                    label: 'Jumlah Laporan',
                    data: dataset,
                    backgroundColor: [
                        '#3b82f6', // biru
                        '#22c55e', // hijau
                        '#ef4444', // merah
                        '#f59e0b', // kuning
                        '#8b5cf6', // ungu
                        '#06b6d4', // cyan
                        '#ec4899', // pink
                        '#10b981', // emerald
                        '#6366f1', // indigo
                        '#f97316', // oranye
                        '#84cc16', // lime
                        '#0ea5e9' // sky
                    ]
                }]
            },
            options: {
                responsive: true,
                indexAxis: 'y', // biar horizontal bar chart (kayak di figma)
                plugins: {
                    legend: {
                        display: false
                    }
                }
            }
        });
    </script>
@endsection
