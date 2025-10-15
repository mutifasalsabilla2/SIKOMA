@extends('admin.template')
@section('content')
    <div class="row">
        <div class="col-12">
            <div class="white-box">
                <h3 class="fw-bold mb-4">Edit Laporan Konservasi</h3>

                <form action="{{ route('admin.laporanKonservasi.update', $laporan->id) }}" method="POST"
                    enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    {{-- Deskripsi Kegiatan --}}
                    <h4 class="fw-bold">Deskripsi Kegiatan</h4>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Judul Laporan</label>
                            <input type="text" name="judulLaporan" class="form-control"
                                value="{{ old('judulLaporan', $laporan->judulLaporan) }}" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Jenis Kegiatan</label>
                            <input type="text" name="jenisKegiatan" class="form-control"
                                value="{{ old('jenisKegiatan', $laporan->jenisKegiatan) }}" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Tanggal Mulai</label>
                            <input type="date" name="tanggalMulai" class="form-control"
                                value="{{ old('tanggalMulai', $laporan->tanggalMulai) }}" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Tanggal Selesai</label>
                            <input type="date" name="tanggalSelesai" class="form-control"
                                value="{{ old('tanggalSelesai', $laporan->tanggalSelesai) }}" required>
                        </div>
                        <div class="col-12 mb-3">
                            <label class="form-label">Keterangan</label>
                            <textarea name="keterangan" class="form-control" rows="3">{{ old('keterangan', $laporan->keterangan) }}</textarea>
                        </div>
                    </div>

                    <hr>

                    {{-- Daerah Kawasan --}}
                    <h4 class="fw-bold">Daerah Kawasan</h4>
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Daerah Lokasi</label>
                            <input type="text" name="daerahLokasi" class="form-control"
                                value="{{ old('daerahLokasi', $laporan->daerahLokasi) }}" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Kabupaten</label>
                            <input type="text" name="kabupaten" class="form-control"
                                value="{{ old('kabupaten', $laporan->kabupaten) }}" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Kecamatan</label>
                            <input type="text" name="kecamatan" class="form-control"
                                value="{{ old('kecamatan', $laporan->kecamatan) }}" required>
                        </div>

                        {{-- Latitude & Longitude --}}
                        <input type="hidden" name="latitude" id="latitude"
                            value="{{ old('latitude', $laporan->latitude) }}" required>
                        <input type="hidden" name="longitude" id="longitude"
                            value="{{ old('longitude', $laporan->longitude) }}" required>

                        <div class="col-12 mb-3">
                            <button type="button" class="btn btn-warning" onclick="getLocation()">Verifikasi Lokasi
                                Saya</button>
                            <small id="locationStatus" class="text-muted d-block mt-2">
                                {{ $laporan->latitude && $laporan->longitude ? '✅ Lokasi sudah diverifikasi' : 'Belum diverifikasi' }}
                            </small>
                        </div>
                    </div>

                    <hr>

                    {{-- Dokumentasi Kegiatan --}}
                    <h4 class="fw-bold">Dokumentasi Kegiatan</h4>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Surat Tugas</label>
                            <input type="file" name="suratTugas" class="form-control" accept=".jpg,.jpeg,.png,.pdf">
                            @if ($laporan->suratTugas)
                                <a href="{{ asset('uploads/laporan/' . $laporan->suratTugas) }}" target="_blank"
                                    class="d-block mt-1">
                                    📂 Lihat File
                                </a>
                            @endif
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Luas Area (ha)</label>
                            <input type="number" name="luasArea" step="0.01" class="form-control"
                                value="{{ old('luasArea', $laporan->luasArea) }}" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Foto Sebelum Kegiatan</label>
                            <input type="file" name="fotoSebelum" class="form-control" accept=".jpg,.jpeg,.png,.pdf">
                            @if ($laporan->fotoSebelum)
                                <a href="{{ asset('uploads/laporan/' . $laporan->fotoSebelum) }}" target="_blank"
                                    class="d-block mt-1">
                                    📂 Lihat File
                                </a>
                            @endif
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Foto Setelah Kegiatan</label>
                            <input type="file" name="fotoSetelah" class="form-control" accept=".jpg,.jpeg,.png,.pdf">
                            @if ($laporan->fotoSetelah)
                                <a href="{{ asset('uploads/laporan/' . $laporan->fotoSetelah) }}" target="_blank"
                                    class="d-block mt-1">
                                    📂 Lihat File
                                </a>
                            @endif
                        </div>
                    </div>


                    <div class="mt-4 text-end">
                        <a href="{{ route('admin.laporanKonservasi.index') }}" class="btn btn-secondary">Batal</a>
                        <button type="submit" class="btn btn-primary">Update Laporan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        function getLocation() {
            const statusEl = document.getElementById("locationStatus");
            if (navigator.geolocation) {
                statusEl.innerHTML = "📍 Sedang mengambil lokasi...";
                navigator.geolocation.getCurrentPosition(
                    function(position) {
                        document.getElementById("latitude").value = position.coords.latitude;
                        document.getElementById("longitude").value = position.coords.longitude;
                        statusEl.innerHTML = "✅ Lokasi berhasil diverifikasi!";
                    },
                    function(error) {
                        switch (error.code) {
                            case error.PERMISSION_DENIED:
                                statusEl.innerHTML = "❌ Akses lokasi ditolak!";
                                break;
                            case error.POSITION_UNAVAILABLE:
                                statusEl.innerHTML = "❌ Informasi lokasi tidak tersedia!";
                                break;
                            case error.TIMEOUT:
                                statusEl.innerHTML = "❌ Permintaan lokasi timeout!";
                                break;
                            default:
                                statusEl.innerHTML = "❌ Gagal mendapatkan lokasi!";
                        }
                    }
                );
            } else {
                statusEl.innerHTML = "❌ Browser tidak mendukung geolocation!";
            }
        }
    </script>
@endsection
