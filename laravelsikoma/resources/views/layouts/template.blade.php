<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>{{ $title }}</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="{{ $website->keyword }}" name="keywords">
    <meta content="{{ $website->deskripsi }}" name="description">

    <link rel="canonical" href="{{ request()->url() }}">

    <meta property="og:title" content="{{ $title }}" />
    <meta property="og:description" content="{{ $website->deskripsi }}" />
    <meta property="og:url" content="{{ request()->fullUrl() }}" />

    @if ($active == 'edukasi' && isset($foto))
        <meta property="og:type" content="article" />
        <meta property="og:image" content="{{ asset('uploads/edukasi/' . $foto) }}" />
    @else
        <meta property="og:type" content="website" />
        <meta property="og:image" content="{{ asset('img/' . $website->icon) }}" />
    @endif

    <!-- Favicon -->
    <link rel="shortcut icon" href="{{ asset('img/' . $website->icon) }}">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Jost:wght@500;600;700&family=Open+Sans:wght@400;500&display=swap"
        rel="stylesheet">

    <!-- Icon Font Stylesheet -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Libraries Stylesheet -->
    <link href="{{ asset('home-assets') }}/lib/animate/animate.min.css" rel="stylesheet">
    <link href="{{ asset('home-assets') }}/lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">
    <link href="{{ asset('home-assets') }}/lib/lightbox/css/lightbox.min.css" rel="stylesheet" />

    <!-- Customized Bootstrap Stylesheet -->
    <link href="{{ asset('home-assets') }}/css/bootstrap.min.css" rel="stylesheet">

    <!-- Template Stylesheet -->
    <link href="{{ asset('home-assets') }}/css/style.css" rel="stylesheet">

    {{-- Sweet Alert --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<style type="text/css">
    .table-responsive::-webkit-scrollbar {
        display: none;
    }

    .map-container {
        position: relative;
        padding-bottom: 56.25%;
        /* Rasio 16:9 */
        height: 0;
        overflow: hidden;
    }

    .map-container iframe {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        border: 0;
    }

    .truncate-4 {
        display: -webkit-box;
        -webkit-line-clamp: 4;
        -webkit-box-orient: vertical;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .img-donasi {
        max-width: 500px;
        max-height: 500px;
        object-fit: contain;
    }

    .produk-img {
        width: 100%;
        height: 250px;
        object-fit: cover;
        object-position: center;
    }

    .dropdown-item {
        white-space: normal !important;
        word-wrap: break-word;
    }

    .visi-misi-section {
        position: relative;
        overflow: hidden;
    }

    .visi-misi-overlay {
        position: absolute;
        inset: 0;
        backdrop-filter: blur(2px);
        /* efek blur */
        background-color: rgba(255, 255, 255, 0.349);
        /* tambahin gelap tipis biar kontras */
        z-index: 1;
    }

    .visi-misi-section .container {
        position: relative;
        z-index: 2;
    }
</style>

<body>

    <!-- Spinner Start -->
    <div id="spinner"
        class="show bg-white position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
        <div class="spinner-border text-primary" role="status" style="width: 3rem; height: 3rem;"></div>
    </div>
    <!-- Spinner End -->

    <!-- Navbar Start -->
    <nav class="navbar navbar-expand-lg bg-white navbar-light sticky-top p-0">
        <a href="{{ url('/') }}" class="navbar-brand d-flex align-items-center px-4 px-lg-5">
            <img src="{{ asset('img/logo.png') }}" alt="Logo" width="50" height="50" class="me-3">
            <h1 class="m-0 fs-3">{{ $website->nama }}</h1>
        </a>
        <button type="button" class="navbar-toggler me-4" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarCollapse">
            <div class="navbar-nav ms-auto p-4 p-lg-0">
                <div class="nav-item dropdown">
                    <a href="#" class="nav-link {{ $active == 'profil' ? 'active' : '' }} dropdown-toggle"
                        data-bs-toggle="dropdown">Profil</a>
                    <div class="dropdown-menu bg-light m-0" style="width: 300px;">
                        <a href="{{ url('/') }}#struktur-organisasi" class="dropdown-item">Struktur Organisasi</a>
                        <a href="{{ url('/') }}#visi-misi" class="dropdown-item">Visi Misi</a>
                        <a href="{{ url('/') }}#sejarah" class="dropdown-item">UPT KPH Tasik Besar Serkap</a>
                    </div>
                </div>
                <a href="{{ url('/edukasi') }}"
                    class="nav-item nav-link {{ $active == 'edukasi' ? 'active' : '' }}">Program</a>
                <div class="nav-item dropdown">
                    <a href="#" class="nav-link {{ $active == 'informasi' ? 'active' : '' }} dropdown-toggle"
                        data-bs-toggle="dropdown">Informasi & Edukasi</a>
                    <div class="dropdown-menu bg-light m-0" style="width: 300px;">
                        <a href="{{ url('informasi') }}#kawasan-konservasi" class="dropdown-item">Kawasan
                            Konservasi</a>
                        <a href="{{ url('informasi') }}#dilindungi" class="dropdown-item">Jenis TSL Dilindungi</a>
                        <a href="{{ url('informasi') }}#executive-summary" class="dropdown-item">Executive Summary</a>
                        <a href="{{ url('informasi') }}#peraturan" class="dropdown-item">Peraturan</a>
                    </div>
                </div>
                <a href="{{ url('/standar-pelayanan') }}"
                    class="nav-item nav-link {{ $active == 'standar-pelayanan' ? 'active' : '' }}">Standar
                    Pelayanan</a>
                <a href="{{ url('/login') }}" class="btn btn-primary py-4 px-lg-4 rounded-0 d-none d-lg-block">Login<i
                        class="fa fa-arrow-right ms-3"></i></a>
            </div>
        </div>
    </nav>
    <!-- Navbar End -->


    @if (session('error'))
        <script>
            Swal.fire({
                icon: 'error',
                title: 'Oops...',
                text: '{{ session('error') }}',
                showConfirmButton: true,
            });
        </script>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <strong>Terjadi kesalahan:</strong>
            <ul class="mb-0 mt-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if (session('success'))
        <script>
            Swal.fire({
                icon: 'success',
                title: 'Berhasil',
                text: '{{ session('success') }}',
                showConfirmButton: true,
            });
        </script>
    @endif


    @yield('content')


    <!-- Modal (letakkan sekali saja di layout bawah, misal sebelum </body>) -->
    <div class="modal fade" id="imageModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content bg-transparent border-0 shadow-none">
                <div class="modal-body text-center p-0">
                    <img id="imageModalSrc" src="" alt="Preview" class="img-fluid rounded">
                </div>
            </div>
        </div>
    </div>



    <!-- Footer Start -->
    <div class="container-fluid bg-dark text-light footer pt-5 mt-5 wow fadeIn" data-wow-delay="0.1s">
        <div class="container py-5">
            <div class="row g-5">
                <div class="col-lg-3 col-md-6">
                    <h4 class="text-light mb-4">Alamat</h4>
                    <p class="mb-2"><i class="fa fa-map-marker-alt me-3"></i>{{ $website->alamat }}</p>
                    <p class="mb-2"><i class="fa fa-phone-alt me-3"></i>{{ $website->telepon }}</p>
                    <p class="mb-2"><i class="fa fa-envelope me-3"></i>{{ $website->email }}</p>
                    <div class="d-flex pt-2">
                        @if (!empty($website->facebook))
                            <a class="btn btn-square btn-outline-light rounded-circle me-2"
                                href="{{ $website->facebook }}" target="_blank">
                                <img src="{{ asset('img/fb.png') }}" alt="Facebook" height="25">
                            </a>
                        @endif

                        @if (!empty($website->instagram))
                            <a class="btn btn-square btn-outline-light rounded-circle me-2"
                                href="{{ $website->instagram }}" target="_blank">
                                <img src="{{ asset('img/ig.webp') }}" alt="Instagram" height="25">
                            </a>
                        @endif
                    </div>

                </div>
                <div class="col-lg-3 col-md-6">
                    <h4 class="text-light mb-4">Jam Operasional</h4>
                    <span>{!! $website->jambuka !!}</span>
                </div>
                <div class="col-lg-6 col-md-12">
                    <h4 class="text-light mb-4">Maps</h4>
                    <div class="map-container">{!! $website->gmaps !!}</div>
                </div>
            </div>
        </div>
    </div>
    <!-- Footer End -->

    <!-- Copyright Start -->
    <div class="container-fluid copyright py-4">
        <div class="container">
            <div class="row">
                <div class="col-md-6 text-center text-md-start mb-3 mb-md-0">
                    &copy; <a class="border-bottom" href="{{ url('/') }}">{{ $website->nama }}</a>, All Right
                    Reserved.
                </div>
            </div>
        </div>
    </div>
    <!-- Copyright End -->

    <!-- Back to Top -->
    <a href="#" class="btn btn-lg btn-primary btn-lg-square rounded-circle back-to-top"><i
            class="bi bi-arrow-up"></i></a>


    <!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('home-assets') }}/lib/wow/wow.min.js"></script>
    <script src="{{ asset('home-assets') }}/lib/easing/easing.min.js"></script>
    <script src="{{ asset('home-assets') }}/lib/waypoints/waypoints.min.js"></script>
    <script src="{{ asset('home-assets') }}/lib/counterup/counterup.min.js"></script>
    <script src="{{ asset('home-assets') }}/lib/owlcarousel/owl.carousel.min.js"></script>
    <script src="{{ asset('home-assets') }}/lib/parallax/parallax.min.js"></script>
    <script src="{{ asset('home-assets') }}/lib/isotope/isotope.pkgd.min.js"></script>
    <script src="{{ asset('home-assets') }}/lib/lightbox/js/lightbox.min.js"></script>

    <!-- Template Javascript -->
    <script src="{{ asset('home-assets') }}/js/main.js"></script>

    <script>
        function showImageModal(img) {
            document.getElementById('imageModalSrc').src = img.src;
            let modal = new bootstrap.Modal(document.getElementById('imageModal'));
            modal.show();
        }
    </script>


    @yield('scripts')
    @stack('scripts')


</body>

</html>
