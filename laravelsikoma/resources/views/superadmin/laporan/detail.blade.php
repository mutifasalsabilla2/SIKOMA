@extends('superadmin.template')
@section('content')
    <a href="{{ route('superadmin.laporanKonservasi.index') }}" class="btn btn-secondary btn-sm text-white mb-2"><i
            class="fas fa-angles-left"></i>Kembali</a>

    <div class="row">
        <div class="col-12">
            <div class="white-box">
                <h4 class="fw-bold">Deskripsi Kegiatan</h4>
                <div class="table-responsive">
                    <table class="table table-borderless">
                        <thead class="bg-light">
                            <tr>
                                <th>Judul Laporan</th>
                                <th>Jenis Kegiatan</th>
                                <th>Tanggal Kegiatan</th>
                                <th>Tanggal Selesai</th>
                                <th>Keterangan</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr class="align-middle">
                                <td>{{ $laporan->judulLaporan }}</td>
                                <td>{{ $laporan->jenisKegiatan }}</td>
                                <td>{{ \Carbon\Carbon::parse($laporan->tanggalMulai)->format('d-m-Y') }}</td>
                                <td>{{ \Carbon\Carbon::parse($laporan->tanggalSelesai)->format('d-m-Y') }}</td>
                                <td>{{ $laporan->keterangan }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <br><br>
                <h4 class="fw-bold">Daerah Kawasan</h4>
                <div class="table-responsive">
                    <table class="table table-borderless">
                        <thead>
                            <tr>
                                <th>Daerah Lokasi</th>
                                <th>Kabupaten</th>
                                <th>Kecamatan</th>
                                <th>Lokasi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr class="align-middle">
                                <td>{{ $laporan->daerahLokasi }}</td>
                                <td>{{ $laporan->kabupaten }}</td>
                                <td>{{ $laporan->kecamatan }}</td>
                                <td>
                                    <a href="https://www.google.com/maps?q={{ $laporan->latitude }},{{ $laporan->longitude }}"
                                        target="_blank" class="btn btn-success text-white">
                                        Lihat Lokasi
                                    </a>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <br><br>
                <h4 class="fw-bold">Dokumentasi Kegiatan</h4>
                <div class="table-responsive">
                    <table class="table table-borderless">
                        <thead>
                            <tr>
                                <th>Surat Tugas</th>
                                <th>Foto Sebelum Kegiatan</th>
                                <th>Foto Setelah Kegiatan</th>
                                <th>Luas Area</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr class="align-middle">
                                <td>
                                    @if (Str::endsWith(strtolower($laporan->suratTugas), '.pdf'))
                                        <a href="{{ asset('uploads/laporan/' . $laporan->suratTugas) }}"
                                            target="_blank">Lihat Surat Tugas (PDF)</a>
                                    @else
                                        <img src="{{ asset('uploads/laporan/' . $laporan->suratTugas) }}" alt="Surat Tugas"
                                            width="100">
                                    @endif
                                </td>

                                <td>
                                    @if (Str::endsWith(strtolower($laporan->fotoSebelum), '.pdf'))
                                        <a href="{{ asset('uploads/laporan/' . $laporan->fotoSebelum) }}"
                                            target="_blank">Lihat Foto Sebelum (PDF)</a>
                                    @else
                                        <img src="{{ asset('uploads/laporan/' . $laporan->fotoSebelum) }}"
                                            alt="Foto Sebelum" width="100">
                                    @endif
                                </td>

                                <td>
                                    @if (Str::endsWith(strtolower($laporan->fotoSetelah), '.pdf'))
                                        <a href="{{ asset('uploads/laporan/' . $laporan->fotoSetelah) }}"
                                            target="_blank">Lihat Foto Setelah (PDF)</a>
                                    @else
                                        <img src="{{ asset('uploads/laporan/' . $laporan->fotoSetelah) }}"
                                            alt="Foto Setelah" width="100">
                                    @endif
                                </td>
                                <td>{{ $laporan->luasArea }} ha</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="text-center mt-4">
                    @if ($laporan->status == 0)
                        <a href="javascript:void(0);" onclick="confirmSetujui({{ $laporan->id }})"
                            class="btn btn-success text-white mx-2 rounded-pill px-4">Setujui</a>

                        <a href="javascript:void(0);" onclick="confirmTolak({{ $laporan->id }})"
                            class="btn btn-danger text-white mx-2 rounded-pill px-4">Tolak</a>
                    @endif

                    @if ($laporan->status == 1)
                        <span class="badge bg-success px-4 py-2 rounded-pill fs-5">Laporan Disetujui</span>
                    @endif

                    @if ($laporan->status == 2)
                        <span class="badge bg-danger px-4 py-2 rounded-pill fs-5">Laporan Ditolak</span>
                    @endif


                </div>

            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        function confirmSetujui(id) {
            Swal.fire({
                title: 'Setujui Laporan?',
                text: "Laporan ini akan ditandai sebagai disetujui.",
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#28a745',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, Setujui',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = "{{ url('superadmin/laporanKonservasi/setujui') }}/" + id;
                }
            });
        }

        function confirmTolak(id) {
            Swal.fire({
                title: 'Tolak Laporan?',
                text: "Laporan ini akan ditandai sebagai ditolak.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, Tolak',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = "{{ url('superadmin/laporanKonservasi/tolak') }}/" + id;
                }
            });
        }
    </script>
@endsection
