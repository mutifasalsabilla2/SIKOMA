@extends('layouts.template')
@section('content')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <style>
        .mySwiper2 .swiper-slide img {
            width: 100%;
            height: 400px;
            object-fit: cover;
            border-radius: 10px;
        }

        .mySwiper .swiper-slide img {
            width: 100%;
            height: 80px;
            object-fit: cover;
            border-radius: 6px;
            border: 2px solid transparent;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .mySwiper .swiper-slide img:hover {
            border: 2px solid #0d6efd;
        }

        .mySwiper .swiper-slide-thumb-active img {
            border: 2px solid #0d6efd;
            box-shadow: 0 0 5px rgba(13, 110, 253, 0.6);
        }

        /* Fullscreen modal image */
        .zoom-image {
            width: 100%;
            height: 100vh;
            object-fit: contain;
            background: #000;
            z-index: 100;
        }

        .modal {
            z-index: 99999 !important;
        }

        .modal-backdrop {
            z-index: 99998 !important;
        }
    </style>

    <!-- Page Header Start -->
    <div class="container-fluid page-header py-5 mb-5 wow fadeIn" data-wow-delay="0.1s">
        <div class="container text-center py-5">
            <h1 class="display-3 text-white mb-4 animated slideInDown">
                {{ $edukasi->kategori == 'Program' ? 'Program' : 'Edukasi' }}</h1>
            <nav aria-label="breadcrumb animated slideInDown">
                <ol class="breadcrumb justify-content-center mb-0">
                    <li class="breadcrumb-item"><a href="{{ url('/') }}">Home</a></li>
                    <li class="breadcrumb-item"><a
                            href="{{ url('/edukasi') }}">{{ $edukasi->kategori == 'Program' ? 'Program' : 'Edukasi' }}</a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">{{ $edukasi->slug }}</li>
                </ol>
            </nav>
        </div>
    </div>
    <!-- Page Header End -->

    <div class="container my-5">
        <div class="row">
            <!-- Kolom kiri: Gambar edukasi -->
            <div class="col-lg-6 mb-4">
                <!-- Swiper utama -->
                <div class="swiper mySwiper2">
                    <div class="swiper-wrapper">
                        <div class="swiper-slide">
                            <img src="{{ asset('uploads/edukasi/' . $edukasi->foto) }}" class="main-image">
                        </div>
                        @foreach ($galeri as $b)
                            <div class="swiper-slide">
                                <img src="{{ asset('uploads/galeri/' . $b->gambar) }}" class="main-image">
                            </div>
                        @endforeach
                    </div>
                    <!-- Tombol navigasi -->
                    <div class="swiper-button-next"></div>
                    <div class="swiper-button-prev"></div>
                </div>

                <!-- Thumbnail -->
                <div class="swiper mySwiper mt-3">
                    <div class="swiper-wrapper">
                        <div class="swiper-slide">
                            <img src="{{ asset('uploads/edukasi/' . $edukasi->foto) }}" class="img-thumbnail">
                        </div>
                        @foreach ($galeri as $b)
                            <div class="swiper-slide">
                                <img src="{{ asset('uploads/galeri/' . $b->gambar) }}" class="img-thumbnail">
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Kolom kanan: Detail edukasi -->
            <div class="col-lg-6 mb-4">
                <h1 class="mb-2">{{ $edukasi->judul }}</h1>
                <h6>{{ \Carbon\Carbon::parse($edukasi->created_at)->translatedFormat('d F Y') }}</h6>
                <hr>
                <div>
                    <span>{!! $edukasi->deskripsi !!}</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal fullscreen -->
    <div id="imageModal" class="modal fade">
        <div class="modal-dialog modal-fullscreen">
            <div class="modal-content bg-dark">
                <div class="modal-header border-0">
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-0">
                    <!-- Swiper fullscreen -->
                    <div class="swiper mySwiperFullscreen">
                        <div class="swiper-wrapper">
                            <div class="swiper-slide">
                                <img src="{{ asset('uploads/edukasi/' . $edukasi->foto) }}" class="zoom-image">
                            </div>
                            @foreach ($galeri as $b)
                                <div class="swiper-slide">
                                    <img src="{{ asset('uploads/galeri/' . $b->gambar) }}" class="zoom-image">
                                </div>
                            @endforeach
                        </div>
                        <!-- Tombol navigasi -->
                        <div class="swiper-button-next"></div>
                        <div class="swiper-button-prev"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

    <script>
        var swiperThumbs = new Swiper(".mySwiper", {
            spaceBetween: 10,
            slidesPerView: 5,
            freeMode: true,
            watchSlidesProgress: true,
        });

        var swiperMain = new Swiper(".mySwiper2", {
            spaceBetween: 10,
            navigation: {
                nextEl: ".mySwiper2 .swiper-button-next",
                prevEl: ".mySwiper2 .swiper-button-prev",
            },
            thumbs: {
                swiper: swiperThumbs,
            },
        });

        var swiperFullscreen = new Swiper(".mySwiperFullscreen", {
            spaceBetween: 10,
            navigation: {
                nextEl: ".mySwiperFullscreen .swiper-button-next",
                prevEl: ".mySwiperFullscreen .swiper-button-prev",
            },
        });

        document.querySelectorAll(".mySwiper2 img").forEach((img, index) => {
            img.style.cursor = "zoom-in";
            img.addEventListener("click", () => {
                var modal = new bootstrap.Modal(document.getElementById('imageModal'));
                modal.show();
                swiperFullscreen.slideTo(index, 0);
            });
        });
    </script>
@endsection
