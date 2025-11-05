@extends('layouts.app')

@section('content')

    <section class="section-padding">
        <div class="container">
            <div class="row g-5">
                <div class="col-lg-5">
                    <img src="{{ asset($kelas->gambar_path) }}" alt="{{ $kelas->nama_kelas }}"
                        class="img-fluid rounded-4 shadow-sm mb-4 w-100" style="max-height: 400px; object-fit: cover;">
                    <h3 class="fw-bold text-dark-blue mb-3">Rp {{ number_format($kelas->harga, 0, ',', '.') }}</h3>

                    {{-- Tombol Daftar mengarah ke halaman registrasi --}}
                    <a href="{{ route('register.step1.show') }}?kelas={{ $kelas->slug }}"
                        class="btn btn-dark-blue btn-lg rounded-pill px-4 w-100 mb-3">
                        Daftar Kelas Ini
                    </a>
                    <a href="{{ url('/') }}" class="btn btn-outline-secondary rounded-pill px-4 w-100">
                        <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar Kelas
                    </a>
                </div>

                <div class="col-lg-7">
                    <h1 class="display-5 fw-bold mb-3">{{ $kelas->nama_kelas }}</h1>
                    <p class="text-muted lead mb-4">{{ $kelas->deskripsi_singkat }}</p>

                    @if ($kelas->durasi)
                        <p><i class="bi bi-clock-fill text-primary me-2"></i><strong>Durasi:</strong> {{ $kelas->durasi }}
                        </p>
                    @endif

                    <hr class="my-4">

                    <h4 class="fw-bold mb-3">Deskripsi Lengkap</h4>
                    {{-- Use {!! !!} if description contains HTML, otherwise use {{ }} --}}
                    <div class="text-secondary mb-4">
                        {!! nl2br(e($kelas->deskripsi_lengkap)) !!} {{-- nl2br converts newlines to <br> --}}
                    </div>

                    @if ($kelas->materi)
                        <h4 class="fw-bold mb-3">Materi yang Dipelajari</h4>
                        {{-- You might want to format this better, e.g., from comma-separated string to list --}}
                        <ul class="list-unstyled text-secondary">
                            @foreach (explode("\n", $kelas->materi) as $materiItem)
                                {{-- Example if Materi uses newlines --}}
                                <li class="mb-2"><i
                                        class="bi bi-check-circle text-success me-2"></i>{{ trim($materiItem) }}</li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            </div>
        </div>
    </section>

@endsection

{{-- Optional: Pre-fill class name on registration form --}}
@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const urlParams = new URLSearchParams(window.location.search);
            const kelasSlug = urlParams.get('kelas');
            if (kelasSlug) {
                // Find the class input field on the registration page (assuming its ID)
                const kelasInput = document.getElementById('nama_kelas'); // ID from register.blade.php
                if (kelasInput) {
                    // You might need to map the slug back to the full name
                    // This is a simple example, a better way involves passing data
                    let kelasName = kelasSlug.replace(/-/g, ' ').replace(/\b\w/g, l => l.toUpperCase());
                    kelasInput.value = kelasName;
                }
            }
        });
    </script>
@endpush
