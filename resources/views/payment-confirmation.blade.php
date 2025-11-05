@extends('layouts.app')

@section('content')
    <section id="payment-confirmation-section" class="section-padding" style="background-color: #f8f9fa;">
        <div class="container">

            <div class="row mb-4">
                <div class="col-12 text-center">
                    <h1 class="display-5 fw-bold">Konfirmasi Pembayaran</h1>
                    <p class="lead text-muted">
                        Selesaikan pembayaran dan unggah bukti transfer di bawah ini.
                    </p>
                </div>
            </div>

            <div class="row justify-content-center">
                <div class="col-lg-10 col-xl-9">
                    <div class="bg-white rounded-4 border p-4 p-md-5 form-panel">

                        <div class="row g-4 g-lg-5">

                            <div class="col-md-5">
                                <h4 class="fw-bold mb-3">Detail Pesanan</h4>
                                <div class="card bg-light border-0 rounded-3 mb-4 p-3">
                                    <p class="mb-1">
                                        <strong class="text-dark-blue">Kelas:</strong>
                                        {{ $data->nama_kelas ?? 'N/A' }}
                                    </p>
                                    <p class="mb-0">
                                        <strong class="text-dark-blue">Harga:</strong>
                                        Rp {{ number_format($data->harga ?? 0, 0, ',', '.') }}
                                    </p>
                                </div>

                                <h4 class="fw-bold mb-3">Instruksi Pembayaran</h4>
                                <p class="small text-muted mb-3">
                                    Silakan lakukan transfer ke nomor rekening berikut dan unggah buktinya di samping.
                                </p>
                                <div class="mb-4 small">
                                    <p class="mb-1"><strong>Bank Tujuan:</strong> Bank ABC</p>
                                    <p class="mb-1"><strong>No. Rekening:</strong> 123-456-7890</p>
                                    <p class="mb-0"><strong>Atas Nama:</strong> PT AfterSchola Edukasi</p>
                                </div>

                                <p class="small text-muted mb-3">
                                    Hubungi admin untuk melakukan pembayaran:
                                </p>
                                <a href="https://api.whatsapp.com/send?phone=62895339549424&text=Halo%20Admin%20AfterSchola%2C%20saya%20butuh%20bantuan%20terkait%20pembayaran."
                                    target="_blank" class="btn btn-success-custom rounded-pill px-3 py-2 w-100">
                                    <i class="bi bi-whatsapp me-2"></i> Hubungi Admin
                                </a>
                            </div>

                            <div class="col-md-7 border-start-md ps-md-5 form-fade-in">
                                <h4 class="fw-bold mb-4 text-center text-md-start">Unggah Bukti Pembayaran</h4>

                                <form action="{{ route('register.step2.store') }}" method="POST" class="contact-form"
                                    enctype="multipart/form-data">
                                    @csrf

                                    <div class="mb-3">
                                        <label for="jumlahBayarKonfirmasi" class="form-label fw-bold">Jumlah yang
                                            Ditransfer</label>
                                        <input type="number"
                                            class="form-control form-control-lg rounded-3 @error('jumlah_bayar_konfirmasi') is-invalid @enderror"
                                            id="jumlahBayarKonfirmasi" name="jumlah_bayar_konfirmasi"
                                            placeholder="Contoh: 700000"
                                            value="{{ old('jumlah_bayar_konfirmasi', $data->jumlah_bayar ?? '') }}"
                                            required>

                                        @error('jumlah_bayar_konfirmasi')
                                            <div class="invalid-feedback d-block fw-bold">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>

                                    <div class="mb-4">
                                        <label for="buktiPembayaran" class="form-label fw-bold">Unggah Bukti
                                            Pembayaran</label>
                                        <input
                                            class="form-control form-control-lg rounded-3 @error('bukti_pembayaran') is-invalid @enderror"
                                            type="file" id="buktiPembayaran" name="bukti_pembayaran" required>

                                        @error('bukti_pembayaran')
                                            <div class="invalid-feedback d-block fw-bold">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                        <div class="form-text">
                                            Format: .jpg, .jpeg, .png (Max: 2MB)
                                        </div>
                                    </div>

                                    <div class="d-flex justify-content-between align-items-center pt-3">
                                        <a href="{{ route('register.step1.show') }}"
                                            class="btn btn-outline-secondary btn-lg rounded-pill px-4">
                                            Batal
                                        </a>
                                        <button type="submit" class="btn btn-dark-blue btn-lg rounded-pill px-5">
                                            <i class="bi bi-cloud-arrow-up-fill me-2"></i> Konfirmasi
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
