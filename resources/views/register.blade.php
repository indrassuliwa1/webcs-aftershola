@extends('layouts.app')

@section('content')
    <section class="py-5 form-background-section" style="background: linear-gradient(135deg, #f0f6ff 0%, #ffffff 100%);">
        <div class="container">

            {{-- Header --}}
            <div class="text-center mb-5">
                <h1 class="fw-bold text-primary display-6 mb-2">Formulir Pendaftaran Kelas</h1>
                <p class="text-muted fs-5">Silakan lengkapi data di bawah ini dengan benar.</p>
            </div>

            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="card border-0 shadow-lg rounded-4 overflow-hidden form-panel">
                        <div class="card-body p-5">
                            <div class="text-center mb-4">
                                <h4 class="fw-bold text-dark">Lengkapi Data Anda</h4>
                                <p class="text-muted">Pastikan seluruh informasi terisi dengan benar sebelum melanjutkan ke
                                    tahap pembayaran.</p>
                            </div>

                            {{-- Error Validation --}}
                            @if ($errors->any())
                                <div class="alert alert-danger rounded-3">
                                    <ul class="mb-0">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            {{-- FORM --}}
                            <form id="paymentForm" action="{{ route('register.step1.store') }}" method="POST"
                                class="form-fade-in">
                                @csrf

                                {{-- Nama Wali / Sekolah --}}
                                <div class="mb-4">
                                    <label for="nama_wali" class="form-label fw-semibold">Nama Wali atau Nama
                                        Sekolah</label>
                                    <input type="text" id="nama_wali" name="nama_wali"
                                        class="form-control form-control-lg rounded-3 shadow-sm @error('nama_wali') is-invalid @enderror"
                                        value="{{ old('nama_wali') }}" placeholder="Cth: Budi Santoso / SMA Negeri 1"
                                        required>
                                    @error('nama_wali')
                                        <div class="invalid-feedback d-block fw-bold">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- Jumlah Peserta --}}
                                <div class="mb-4">
                                    <label for="jumlah_peserta" class="form-label fw-semibold">Jumlah Peserta</label>
                                    <input type="number" id="jumlah_peserta" name="jumlah_peserta"
                                        class="form-control form-control-lg rounded-3 shadow-sm @error('jumlah_peserta') is-invalid @enderror"
                                        value="{{ old('jumlah_peserta') }}" placeholder="Cth: 10" required>
                                    @error('jumlah_peserta')
                                        <div class="invalid-feedback d-block fw-bold">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- Nama Kelas --}}
                                <div class="mb-4">
                                    <label for="nama_kelas" class="form-label fw-semibold">Kelas yang Diambil</label>
                                    <input type="text" id="nama_kelas" name="nama_kelas"
                                        class="form-control form-control-lg rounded-3 shadow-sm @error('nama_kelas') is-invalid @enderror"
                                        value="{{ old('nama_kelas') }}" placeholder="Cth: Full-Stack Web Developer"
                                        required>
                                    @error('nama_kelas')
                                        <div class="invalid-feedback d-block fw-bold">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- Harga Kelas --}}
                                <div class="mb-4">
                                    <label for="harga" class="form-label fw-semibold">Harga Kelas</label>
                                    <div class="input-group input-group-lg shadow-sm">
                                        <span class="input-group-text bg-light fw-bold">Rp</span>
                                        <input type="number" id="harga" name="harga"
                                            class="form-control rounded-end-3" value="{{ old('harga') }}"
                                            placeholder="Cth: 1500000">
                                    </div>
                                </div>

                                {{-- Alamat --}}
                                <div class="mb-4">
                                    <label for="alamat" class="form-label fw-semibold">Alamat</label>
                                    <textarea id="alamat" name="alamat" rows="3" class="form-control form-control-lg rounded-3 shadow-sm"
                                        placeholder="Masukkan Alamat Lengkap">{{ old('alamat') }}</textarea>
                                </div>

                                {{-- Jumlah Bayar --}}
                                <div class="mb-4">
                                    <label for="jumlah_bayar" class="form-label fw-semibold">Jumlah yang Dibayar</label>
                                    <div class="input-group input-group-lg shadow-sm">
                                        <span class="input-group-text bg-light fw-bold">Rp</span>
                                        <input type="number" id="jumlah_bayar" name="jumlah_bayar"
                                            class="form-control rounded-end-3" value="{{ old('jumlah_bayar') }}"
                                            placeholder="Cth: 500000">
                                    </div>
                                </div>

                                {{-- Email --}}
                                <div class="mb-4">
                                    <label for="email" class="form-label fw-semibold">Email</label>
                                    <input type="email" id="email" name="email"
                                        class="form-control form-control-lg rounded-3 shadow-sm @error('email') is-invalid @enderror"
                                        value="{{ old('email') }}" placeholder="Cth: budi@email.com" required>
                                    @error('email')
                                        <div class="invalid-feedback d-block fw-bold">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- WhatsApp --}}
                                <div class="mb-5">
                                    <label for="whatsapp" class="form-label fw-semibold">No WhatsApp (Aktif)</label>
                                    <input type="tel" id="whatsapp" name="whatsapp"
                                        class="form-control form-control-lg rounded-3 shadow-sm @error('whatsapp') is-invalid @enderror"
                                        value="{{ old('whatsapp') }}" placeholder="Cth: 081234567890" required>
                                    @error('whatsapp')
                                        <div class="invalid-feedback d-block fw-bold">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- Tombol Aksi --}}
                                <div class="d-flex justify-content-end gap-2 pt-3">
                                    <a href="{{ url('/') }}"
                                        class="btn btn-outline-secondary btn-lg rounded-pill px-4">
                                        Batal
                                    </a>
                                    <button type="submit" id="lanjutButton"
                                        class="btn btn-primary btn-lg rounded-pill px-5 shadow-sm">
                                        Lanjut ke Pembayaran
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>

                    {{-- Footer Info --}}
                    <div class="text-center mt-4">
                        <small class="text-muted">AfterSchola © {{ date('Y') }}. Semua hak cipta dilindungi.</small>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
