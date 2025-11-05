@extends('layouts.app')

@section('content')

<section class="section-padding">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-9">
                
                <!-- Judul -->
                <h1 class="display-5 fw-bold mb-3">{{ $berita->judul }}</h1>
                
                <!-- Info Penulis & Tanggal -->
                <div class="berita-meta mb-4">
                    <span><i class="bi bi-person-fill"></i> {{ $berita->penulis }}</span> | 
                    <span><i class="bi bi-calendar-event-fill"></i> {{ $berita->created_at->format('d F Y') }}</span>
                </div>
                
                <!-- Gambar Utama -->
                <img src="{{ asset($berita->gambar_path) }}" alt="{{ $berita->judul }}" class="img-fluid rounded-4 shadow-sm mb-4 berita-detail-img">
                
                <!-- Konten Isi Berita -->
                <div class="fs-5 berita-detail-content">
                    {!! nl2br(e($berita->isi)) !!}
                </div>
                
                <hr class="my-5">
                
                <a href="{{ url('/') }}#berita" class="btn btn-outline-secondary rounded-pill px-4">
                    <i class="bi bi-arrow-left me-1"></i> Kembali ke Berita
                </a>
            </div>
        </div>
    </div>
</section>

@endsection