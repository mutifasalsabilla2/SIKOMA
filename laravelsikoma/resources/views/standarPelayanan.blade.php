@extends('layouts.template')
@section('content')
    <!-- Page Header Start -->
    <div class="container-fluid page-header py-5 mb-5 wow fadeIn" data-wow-delay="0.1s">
        <div class="container text-center py-5">
            <h1 class="display-3 text-white mb-4 animated slideInDown">Standar Pelayanan</h1>
            <nav aria-label="breadcrumb animated slideInDown">
                <ol class="breadcrumb justify-content-center mb-0">
                    <li class="breadcrumb-item"><a href="{{ url('/') }}">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Standar Pelayanan</li>
                </ol>
            </nav>
        </div>
    </div>
    <!-- Page Header End -->

    <!-- Standar Pelayanan Start -->
    <div class="container py-5">
        <div class="row g-4">
            <div class="col-12">
                <div class="text-center mx-auto mb-5" style="max-width: 600px;">
                    <h6 class="text-secondary text-uppercase">Komitmen Kami</h6>
                    <h1 class="mb-4">Standar Pelayanan UPT KPH Tasik Besar Serkap</h1>
                    <p class="text-muted">Kami berkomitmen memberikan pelayanan terbaik sesuai dengan standar yang telah ditetapkan untuk kepuasan dan kepercayaan masyarakat.</p>
                </div>
            </div>
        </div>

        @if($standarPelayanan->count() > 0)
            <div class="row g-4">
                @foreach($standarPelayanan as $index => $item)
                    <div class="col-lg-6 col-md-12 wow fadeInUp" data-wow-delay="{{ 0.1 + ($index * 0.1) }}s">
                        <div class="card h-100 border-0 shadow-sm">
                            <div class="card-header bg-primary text-white">
                                <h5 class="card-title mb-0">
                                    <i class="fas fa-clipboard-check me-2"></i>
                                    {{ $item->judul }}
                                </h5>
                            </div>
                            <div class="card-body">
                                <div class="mb-3">
                                    <span class="badge bg-secondary rounded-pill">{{ $item->kategori }}</span>
                                </div>
                                <p class="card-text text-muted">{{ $item->deskripsi }}</p>
                                @if($item->created_at)
                                    <small class="text-muted">
                                        <i class="fas fa-calendar-alt me-1"></i>
                                        Ditetapkan: {{ \Carbon\Carbon::parse($item->created_at)->format('d F Y') }}
                                    </small>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="row">
                <div class="col-12">
                    <div class="text-center py-5">
                        <div class="mb-4">
                            <i class="fas fa-clipboard-list fa-4x text-muted"></i>
                        </div>
                        <h4 class="text-muted">Standar Pelayanan Belum Tersedia</h4>
                        <p class="text-muted">Informasi standar pelayanan sedang dalam proses penyusunan dan akan segera dipublikasikan.</p>
                    </div>
                </div>
            </div>
        @endif

        <!-- Contact Information -->
        <div class="row mt-5">
            <div class="col-12">
                <div class="bg-light rounded p-4">
                    <div class="row g-4">
                        <div class="col-lg-6">
                            <h5 class="mb-3">
                                <i class="fas fa-info-circle me-2 text-primary"></i>
                                Informasi Layanan
                            </h5>
                            <p class="mb-2"><i class="fa fa-map-marker-alt me-3 text-primary"></i>{{ $website->alamat }}</p>
                            <p class="mb-2"><i class="fa fa-phone-alt me-3 text-primary"></i>{{ $website->telepon }}</p>
                            <p class="mb-2"><i class="fa fa-envelope me-3 text-primary"></i>{{ $website->email }}</p>
                        </div>
                        <div class="col-lg-6">
                            <h5 class="mb-3">
                                <i class="fas fa-clock me-2 text-primary"></i>
                                Jam Operasional
                            </h5>
                            <div class="text-muted">
                                {!! $website->jambuka !!}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Standar Pelayanan End -->
@endsection
