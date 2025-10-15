@extends('layouts.template')
@section('content')
    <!-- Carousel Start -->
    <div class="container-fluid p-0 wow fadeIn" data-wow-delay="0.1s">
        <div id="header-carousel" class="carousel slide" data-bs-ride="carousel">
            <div class="carousel-inner">
                @foreach ($banner as $b)
                    <div class="carousel-item {{ $loop->first ? 'active' : '' }}">
                        <img class="w-100" src="{{ asset('uploads/galeri/' . $b->gambar) }}" alt="Image">
                        <div class="carousel-caption">
                            <div class="container">
                                <div class="row justify-content-center">
                                    <div class="col-lg-8">
                                        <h1 class="display-3 text-white mb-2 animated slideInDown">
                                            Selamat Datang di <br> {{ $website->deskripsi }}
                                        </h1>
                                        <p class="fs-4">
                                            Kini telah hadir Sistem Informasi Konservasi untuk
                                            Unit Pelaksanaan Teknis Kesatuan Pengelolaan Hutan
                                            Tasik Besar Serkap</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            @if ($banner->count() > 1)
                <button class="carousel-control-prev" type="button" data-bs-target="#header-carousel" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Previous</span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#header-carousel" data-bs-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Next</span>
                </button>
            @endif
        </div>
    </div>
    <!-- Carousel End -->


    <!-- Struktur Start -->
    <div id="struktur-organisasi" class="container-xxl py-5">
        <div class="container">
            <div class="text-center wow fadeInUp" data-wow-delay="0.1s">
                <h6 class="text-secondary text-uppercase">Struktur Organisasi</h6>
                <h1 class="mb-5">Struktur Unit Pelaksanaan Teknis Kesatuan Pengelolaan Hutan</h1>
            </div>
            <img src="{{ asset('img/' . $website->struktur) }}" alt="Struktur Organisasi" class="img-fluid">
        </div>
    </div>
    <!-- Struktur End -->


    <!-- Visi Misi Start -->
    <div id="visi-misi" class="container-xxl py-5 visi-misi-section"
        style="background-image: url('{{ asset('img/visi-misi.jpg') }}'); background-size: cover; background-position: center; position: relative;">

        <!-- overlay blur -->
        <div class="visi-misi-overlay"></div>

        <div class="container position-relative">
            <div class="text-center wow fadeInUp" data-wow-delay="0.1s">
                <h6 class="text-secondary text-uppercase">Visi & Misi</h6>
                <h1 class="mb-5">Visi dan Misi Unit Pelaksanaan Teknis Kesatuan Pengelolaan Hutan</h1>

                <br>
                <div class="text-start fw-bold mb-4" style="color: black;">
                    <p class="mb-2">Visi:</p>
                    <span>
                        {!! $website->visi !!}
                    </span>
                </div>

                <div class="text-start fw-bold" style="color: black;">
                    <p class="mb-2">Misi:</p>
                    <span>
                        {!! $website->misi !!}
                    </span>
                </div>
            </div>
        </div>
    </div>
    <!-- Visi Misi End -->


    <!-- Sejarah Start -->
    <div id="sejarah" class="container-xxl py-5">
        <div class="container">
            <div class="text-center wow fadeInUp" data-wow-delay="0.1s">
                <h6 class="text-secondary text-uppercase">Sejarah</h6>
                <h1 class="mb-5">Sejarah Unit Pelaksanaan Teknis Kesatuan Pengelolaan Hutan Tasik Besar Serkap</h1>
            </div>

            <br>
            <div class="row g-4">
                <div class="col-lg-6">
                    <h4>Sejarah</h4>
                    <p style="text-align: justify;">Unit Pelaksana Teknis Kesatuan Pengelolaan Hutan (UPT KPH) Tasik Besar
                        Serkap adalah unit pelaksana
                        teknis di bawah Dinas Lingkungan Hidup dan Kehutanan Provinsi Riau yang bertugas melaksanakan
                        kegiatan pengelolaan hutan di wilayah kerjanya. KPH Tasik Besar Serkap memiliki wilayah kerja di
                        Kabupaten Siak dan Pelalawan, Riau, dengan luas mencapai ratusan ribu hektar.
                        <br><br>
                        Pembentukan KPH Tasik Besar Serkap tidak lepas dari kebijakan pemerintah pusat dan daerah dalam
                        rangka pengelolaan hutan yang lebih efektif dan efisien, serta mendukung pembangunan
                        berkelanjutan. Beberapa poin penting terkait sejarah pembentukannya
                        <br><br>
                        Namun, dengan dukungan dari berbagai pihak, termasuk pemerintah, masyarakat, dan pelaku usaha,
                        diharapkan KPH Tasik Besar Serkap dapat melaksanakan tugas dan fungsinya secara optimal, sehingga
                        pengelolaan hutan di wilayah kerjanya dapat berjalan berkelanjutan dan memberikan manfaat bagi semua
                        pihak.
                    </p>
                </div>
                <div class="col-lg-6">
                    <h4>Peraturan Gubenur Riau :</h4>
                    <p style="text-align: justify;">
                        KPH Tasik Besar Serkap dibentuk berdasarkan Peraturan Gubernur Riau yang
                        mengatur tentang pembentukan dan pengelolaan KPH di wilayah Provinsi Riau.
                    </p>

                    <h4>Wilayah Kerja yang Luas :</h4>
                    <p style="text-align: justify;">
                        KPH Tasik Besar Serkap memiliki wilayah kerja yang cukup luas, mencakup Kabupaten Siak dan
                        Pelalawan, yang merupakan kawasan hutan dengan berbagai potensi dan fungsi.
                    </p>

                    <h4>Tugas dan Fungsi KPH Tasik Besar Serkap:</h4>
                    <p style="text-align: justify;">
                    <ol>
                        <li>Tata Hutan dan Penyusunan Rencana Pengelolaan</li>
                        <li>Pemanfaatan Hutan</li>
                        <li>Rehabilitasi dan Reklamasi Hutan</li>
                        <li>Perlindungan Hutan</li>
                        <li>Konservasi Sumber Daya Alam</li>
                        <li>Pengendalian Kebakaran Hutan dan Lahan</li>
                    </ol>
                    </p>
                </div>
            </div>
        </div>
    </div>
    <!-- Sejarah End -->


    <!-- Edukasi Start -->
    <div class="container-xxl py-5">
        <div class="container">
            <div class="text-center wow fadeInUp" data-wow-delay="0.1s">
                <h6 class="text-secondary text-uppercase">Program</h6>
                <h1 class="mb-5">Program UPT KPH Tasik Besar Serkap</h1>
            </div>
            <div class="row g-4">
                @foreach ($edukasi as $p)
                    <div class="col-md-4 wow fadeInUp" data-wow-delay="0.1s">
                        <div class="border rounded">
                            <img src="{{ asset('uploads/edukasi/' . $p->foto) }}" alt="Foto Edukasi" class="produk-img"
                                style="cursor: zoom-in;" onclick="showImageModal(this)">

                            <h4 class="m-3">{{ $p->judul }}</h4>

                            <span class="truncate-4 mb-3 px-3">{!! $p->deskripsi !!}</span>

                            <div class="mb-3 px-3">
                                <a href="{{ url('edukasi/' . $p->slug) }}" class="btn btn-primary">Selengkapnya</a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
    <!-- Edukasi End -->


    <!-- Pengelola Start -->
    <div id="pengelola" class="container-xxl py-5 visi-misi-section"
        style="background-image: url('{{ asset('img/pengelola.jpg') }}'); background-size: cover; background-position: center; position: relative;">

        <!-- overlay blur -->
        <div class="visi-misi-overlay"></div>

        <div class="container position-relative">
            <div class="bg-white rounded">
                <div class="row">
                    <div class="col-lg-5">
                        <img src="{{ asset('img/pengelola.jpg') }}" alt="Pengelola Hutan" class="img-fluid rounded"
                            style="height: 500px; object-fit: cover;">
                    </div>

                    <div class="col-lg-7">
                        <div class="my-5 mx-3">
                            <h2>Pengelola Hutan</h2>
                            <p>Pengelolaan hutan adalah serangkaian kegiatan yang bertujuan untuk merawat, melindungi,dan
                                memanfaatkan sumber daya hutan secara berkelanjutan. Ini mencakup berbagai aspek seperti
                                perencanaan, pemanfaatan, rehabilitasi, perlindungan, dan konservasi hutan, dengan tujuan
                                menjaga kelestarian hutan baik secara ekologis maupun ekonomis</p>

                            <p>Tujuan Pengelolaan Hutan:
                            <ol>
                                <li>Kelestarian Ekologis</li>
                                <li>Kelestarian Ekonomis</li>
                                <li>Kesejahteraan Masyarakat</li>
                                <li>Tata Hutan dan Rencana Pengelolaan</li>
                            </ol>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Pengelola End -->
@endsection
