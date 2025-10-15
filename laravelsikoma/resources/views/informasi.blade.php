@extends('layouts.template')
@section('content')
    <!-- Page Header Start -->
    <div class="container-fluid page-header py-5 mb-5 wow fadeIn" data-wow-delay="0.1s">
        <div class="container text-center py-5">
            <h1 class="display-5 text-white mb-4 animated slideInDown">Informasi dan Edukasi <br>
                Seputar Konservasi Bersama Masayarakat</h1>
        </div>
    </div>
    <!-- Page Header End -->

    <!-- Kawasan Konservasi Start -->
    <div id="kawasan-konservasi" class="container-fluid py-3">
        <div class="row g-4">
            <div class="col-lg-7">
                <img src="{{ asset('img/' . $kawasan->gambar) }}" alt="Peta" class="img-fluid">
            </div>
            <div class="col-lg-5">
                <h4>Kawasan Konservasi</h4>
                <span style="text-align: justify;">
                    {!! $kawasan->deskripsi !!}
                </span>

                <h4>Data Statistik</h4>
                <div class="row">
                    <div class="col-4 d-flex">
                        <div
                            class="bg-warning shadow-sm px-3 py-4 text-center flex-fill d-flex align-items-center justify-content-center">
                            <h5 class="m-0">Luas Kawasan <br> {{ $kawasan->luasKawasan }}</h5>
                        </div>
                    </div>
                    <div class="col-4 d-flex">
                        <div
                            class="bg-warning shadow-sm px-3 py-4 text-center flex-fill d-flex align-items-center justify-content-center">
                            <h5 class="m-0">Jenis Kawasan <br> {{ $kawasan->jenisKawasan }}</h5>
                        </div>
                    </div>
                    <div class="col-4 d-flex">
                        <div
                            class="bg-warning shadow-sm px-3 py-4 text-center flex-fill d-flex align-items-center justify-content-center">
                            <h6 class="m-0">{{ $kawasan->alamat }}
                            </h6>
                        </div>
                    </div>
                </div>

                <br>
                <h4>Data Statistik</h4>
                <p style="text-align: justify;">
                    Kondisi saat ini: {{ $kawasan->kondisi }} <br>
                    {{ $kawasan->status }}
                </p>
            </div>
        </div>
    </div>
    </div>
    <!-- Kawasan Konservasi End -->


    <!-- Satwa DIlindungi Start -->
    <div id="dilindungi" class="container-fluid py-5">
        <div class="text-center wow fadeInUp" data-wow-delay="0.1s">
            <h1 class="mb-3">Tumbuhan, <br>Satwa di Lindungi</h1>
            <p class="mx-lg-5 mb-5">Hutan mangrove mempunyai banyak sekali manfaat untuk Indonesia. Kini kami bersama-sama
                dengan
                lembaga,
                kelompok, maupun perseorangan melakukan penanaman dan monitoring mangrove.</p>
        </div>

        <a href="{{ url('edukasi') }}?kategori=Satwa" class="btn btn-primary mb-3">Lebih Banyak</a>
        <div class="row g-4">
            @foreach ($satwa as $p)
                <div class="col-md-4 wow fadeInUp" data-wow-delay="0.1s">
                    <div class="border rounded">
                        <img src="{{ asset('uploads/edukasi/' . $p->foto) }}" alt="Foto Edukasi" class="produk-img"
                            style="cursor: zoom-in;" onclick="showImageModal(this)">

                        <h6 class="mt-3 mx-3">{{ \Carbon\Carbon::parse($p->created_at)->translatedFormat('d F Y') }}
                        </h6>
                        <h4 class="mx-3 mb-3">{{ $p->judul }}</h4>

                        <span class="truncate-4 mb-3 px-3">{!! $p->deskripsi !!}</span>

                        <div class="mb-3 px-3">
                            <a href="{{ url('edukasi/' . $p->slug) }}" class="btn btn-primary">Selengkapnya</a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
    <!-- Satwa DIlindungi End -->



    <!-- Edukasi Start -->
    <div id="executive-summary" class="container-fluid py-5">
        <div class="text-center wow fadeInUp" data-wow-delay="0.1s">
            <h1 class="mb-3">Executive Summary</h1>
        </div>

        <div class="text-end mb-3">
            <a href="{{ url('edukasi') }}?kategori=Executive" class="btn btn-primary">Lihat Informasi Lainnya</a>
        </div>

        <div class="row g-4">
            @foreach ($executive as $p)
                <div class="col-md-4 wow fadeInUp" data-wow-delay="0.1s">
                    <div class="border rounded">
                        <img src="{{ asset('uploads/edukasi/' . $p->foto) }}" alt="Foto Edukasi" class="produk-img"
                            style="cursor: zoom-in;" onclick="showImageModal(this)">

                        <h6 class="mt-3 mx-3">{{ \Carbon\Carbon::parse($p->created_at)->translatedFormat('d F Y') }}
                        </h6>
                        <h4 class="mx-3 mb-3">{{ $p->judul }}</h4>

                        <span class="truncate-4 mb-3 px-3">{!! $p->deskripsi !!}</span>

                        <div class="mb-3 px-3">
                            <a href="{{ url('edukasi/' . $p->slug) }}" class="btn btn-primary">Selengkapnya</a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
    <!-- Edukasi End -->



    <!-- Peraturan Start -->
    <div id="peraturan" class="container py-5">
        <div class="text-center wow fadeInUp" data-wow-delay="0.1s">
            <h1 class="mb-3">Daftar Peraturan</h1>
        </div>

        @foreach ($peraturan as $p)
            <div class="border rounded wow fadeInUp p-3 mb-3" data-wow-delay="0.1s">
                <div class="d-flex flex-column flex-md-row align-items-start align-items-md-center justify-content-between">
                    <!-- Keterangan -->
                    <div class="mb-3 mb-md-0">
                        <h4>{{ $p->nama }}</h4>
                        <p class="mb-2">{{ $p->deskripsi }}</p>
                        <p>Tahun: {{ $p->tahun }} | Nomor: {{ $p->nomor }}</p>
                    </div>

                    <!-- Tombol -->
                    <div class="text-md-end">
                        <a href="{{ asset('uploads/peraturan/' . $p->file) }}" download class="btn btn-primary">
                            Unduh PDF <i class="fas fa-download"></i>
                        </a>
                    </div>
                </div>
            </div>
        @endforeach

    </div>
    <!-- Peraturan End -->
@endsection
