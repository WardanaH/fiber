@extends('layouts.app')

@section('title', 'Beranda - ISP Connect')

@section('content')
<header class="hero-section text-center">
    <div class="container">
        <h1 class="display-3 fw-bold">Internet Cepat, Tanpa Batas</h1>
        <p class="lead">Nikmati koneksi fiber optik terbaik untuk rumah dan bisnis Anda.</p>
        <a href="#paket" class="btn btn-danger btn-lg mt-3">Lihat Paket</a>
    </div>
</header>

<section id="paket" class="py-5 bg-light">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold">Pilih Paket Anda</h2>
        </div>
        <div class="row g-4">
            @foreach($services as $service)
                @foreach($service->packages as $package)
                <div class="col-md-4">
                    <div class="card h-100 shadow-sm border-0">
                        <div class="card-body text-center">
                            <h5 class="text-muted small">{{ $service->name }}</h5>
                            <h3 class="fw-bold">{{ $package->package_name }}</h3>
                            <h2 class="text-danger fw-bold my-3">{{ $package->speed }}</h2>
                            <h4>Rp {{ number_format($package->price, 0, ',', '.') }}</h4>
                            <a href="#daftar" class="btn btn-outline-danger mt-3 w-100">Pilih Paket</a>
                        </div>
                    </div>
                </div>
                @endforeach
            @endforeach
        </div>
    </div>
</section>

<section id="daftar" class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow p-4">
                    <h3 class="fw-bold text-center mb-4">Form Pendaftaran</h3>
                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif
                    <form action="{{ route('order.store') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Pilih Paket</label>
                            <select name="package_id" class="form-select">
                                @foreach($services as $service)
                                    @foreach($service->packages as $package)
                                        <option value="{{ $package->id }}">{{ $package->package_name }} ({{ $package->speed }})</option>
                                    @endforeach
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Nama Lengkap</label>
                            <input type="text" name="customer_name" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Nomor WhatsApp</label>
                            <input type="text" name="customer_phone" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Alamat</label>
                            <textarea name="installation_address" class="form-control" rows="3" required></textarea>
                        </div>
                        <button type="submit" class="btn btn-danger w-100">Kirim Pengajuan</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
