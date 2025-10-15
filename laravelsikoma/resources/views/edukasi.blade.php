@extends('layouts.template')
@section('content')
    <?php
    if ($kategori == 'Program') {
        $kategori = 'Program';
    } else {
        $kategori = 'Edukasi';
    }
    ?>
    <!-- Page Header Start -->
    <div class="container-fluid page-header py-5 mb-5 wow fadeIn" data-wow-delay="0.1s">
        <div class="container text-center py-5">
            <h1 class="display-3 text-white mb-4 animated slideInDown">{{ $kategori }}</h1>
            <nav aria-label="breadcrumb animated slideInDown">
                <ol class="breadcrumb justify-content-center mb-0">
                    <li class="breadcrumb-item"><a href="{{ url('/') }}">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">{{ $kategori }}</li>
                </ol>
            </nav>
        </div>
    </div>
    <!-- Page Header End -->

    <!-- Edukasi Start -->
    <div class="container-xxl py-5">
        <div class="container">
            <div class="row g-4">
                @foreach ($edukasi as $p)
                    <div class="col-md-4 wow fadeInUp" data-wow-delay="0.1s">
                        <div class="border rounded">
                            <img src="{{ asset('uploads/edukasi/' . $p->foto) }}" alt="Foto Edukasi" class="produk-img"
                                style="cursor: zoom-in;" onclick="showImageModal(this)">

                            <h4 class="m-3">{{ $p->judul }}</h4>

                            <span class="truncate-4 mb-3 px-3">{!! $p->deskripsi !!}</span>

                            <div class="mb-3 px-3">
                                <a href="{{ url('edukasi/' . $p->slug) }}" class="btn btn-primary">LEARN MORE</a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
    <!-- Edukasi End -->
@endsection
