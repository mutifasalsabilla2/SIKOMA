@extends('layouts.template')
@section('content')
    <!-- Page Header Start -->
    <div class="container-fluid page-header py-5 mb-5 wow fadeIn" data-wow-delay="0.1s">
        <div class="container text-center py-5">
            <h1 class="display-3 text-white mb-4 animated slideInDown">Profil Kami</h1>
            <nav aria-label="breadcrumb animated slideInDown">
                <ol class="breadcrumb justify-content-center mb-0">
                    <li class="breadcrumb-item"><a href="{{ url('/') }}">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Profil</li>
                </ol>
            </nav>
        </div>
    </div>
    <!-- Page Header End -->

    <!-- Visi Misi Start -->
    <div class="container-xxl py-5">
        <div class="container">
            <div class="row g-5 align-items-stretch">
                <div class="col-lg-6 d-flex">
                    <div class="bg-white border rounded p-3 text-center h-100 w-100">
                        <h3>Visi</h3>
                        <p>“Menjadi tempat perlindungan terbaik bagi kucing jalanan yang terlantar,
                            dengan menciptakan lingkungan yang aman, sehat, dan penuh kasih sayang
                            serta mendorong kesadaran masyarakat akan pentingnya perlindungan dan
                            kesejahterahan hewan.”</p>
                    </div>
                </div>

                <div class="col-lg-6 d-flex">
                    <div class="bg-white border rounded p-3 text-center h-100 w-100">
                        <h3>Misi</h3>
                        <ol class="text-start">
                            <li class="mb-3">Menyelamatkan kucing jalanan yang terlantar, sakit, atau terluka serta
                                memberikan perawatan medis, nutrisi, dan kasih sayang yang layak.</li>
                            <li>Melakukan rehabilitasi fisik dan emosional untuk kucing yang diselamatkan dan
                                mencarikan rumah adopsi yang penuh dengan tanggung jawab dan cinta.
                                Meningkatkan kesadaran masyarakat tentang pentingnya kesejahteraan hewan
                                melalui edukasi, kampanye, sterilisasi, dan program adopsi yang berkelanjutan.
                                Menjalin kerja sama dengan komunitas pecinta hewan, klinik hewan, dan instansi
                                terkait untuk memperluas jangkauan penyelamatan dan program adopsi.</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Visi Misi End -->
@endsection
