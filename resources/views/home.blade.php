@extends('layouts.app')

@section('title', 'Kantin Modern - Beranda')

@section('content')
    <section class="hero-section"
        style="background: linear-gradient(rgba(0, 0, 0, 0.4), rgba(0, 0, 0, 0.4)), url('img/numnum.jpg') no-repeat center center; background-size: cover;">
        <div class="container">
            <div class="row justify-content-center align-items-center min-vh-60">
                <div class="col-lg-8 text-center text-white">
                    <h1 class="display-3 fw-bold mb-4 animate__animated animate__fadeInDown">Selamat Datang di NumNum Tea
                    </h1>
                    <p class="lead mb-5 fs-4 animate__animated animate__fadeIn animate__delay-1s">Berbagai macam minuman
                        segar. Pesan sekarang dan nikmati!</p>
                    <div class="d-flex gap-3 justify-content-center animate__animated animate__fadeIn animate__delay-1s">
                        <a href="{{ route('products.index') }}" class="btn btn-primary btn-lg px-4 py-3 rounded-pill shadow">
                            <i class="bi bi-menu-up me-2"></i> Lihat Menu
                        </a>
                        <a href="#featured" class="btn btn-outline-light btn-lg px-4 py-3 rounded-pill">
                            <i class="bi bi-stars me-2"></i> Spesial Hari Ini
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="py-5">
        <div class="container">
            <div class="row mb-4 text-center">
                <h2>Tentang</h2>
            </div>
            <div class="row align-items-center flex-column flex-lg-row">
                <!-- Kolom Gambar -->
                <div class="col-lg-6 text-center mb-4 mb-lg-0">
                    <img src="{{ asset('img/numnum1.jpg') }}" alt="NumNum Tea" class="img-fluid" style="max-height: 500px;">
                </div>
                <!-- Kolom Teks -->
                <div class="col-lg-6">
                    <p class="text-start">
                        NumNum Tea adalah kantin modern yang menyediakan berbagai macam minuman segar. Kami menggunakan
                        bahan-bahan terbaik dan segar untuk membuat minuman yang lezat dan menyegarkan. Fokus kami adalah
                        memberikan pengalaman terbaik bagi pelanggan dengan cita rasa yang otentik dan inovatif.
                    </p>
                </div>
            </div>
        </div>
    </div>

    <section class="py-5">
        <div class="container">
            <div class="row mb-4">
                <div class="col-md-8">
                    <h2>Kategori Populer</h2>
                    <p class="text-muted">Temukan minuman favorit Anda berdasarkan kategori</p>
                </div>
                <div class="col-md-4 text-end">
                    <a href="{{ route('products.index') }}" class="btn btn-outline-primary">Lihat Semua</a>
                </div>
            </div>

            <div class="row">
                @foreach ($categories as $category)
                    <div class="col-md-3 col-6 mb-4">
                        <a href="{{ route('products.index', ['category' => $category->slug]) }}"
                            class="text-decoration-none">
                            <div class="card h-100 text-center hover-lift">
                                <div class="card-body">
                                    <i class="bi bi-grid-3x3-gap-fill fs-1 text-primary mb-3"></i>
                                    <h5 class="card-title">{{ $category->name }}</h5>
                                    <p class="card-text text-muted">{{ $category->products_count }} Item</p>
                                </div>
                            </div>
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section id="featured" class="py-5 bg-light">
        <div class="container">
            <div class="row mb-4">
                <div class="col-md-8">
                    <h2>Menu Unggulan</h2>
                    <p class="text-muted">Pilihan terbaik dari menu kami</p>
                </div>
                <div class="col-md-4 text-end">
                    <a href="{{ route('products.index') }}" class="btn btn-outline-primary">Lihat Semua</a>
                </div>
            </div>

            <div class="row">
                @foreach ($products as $product)
                    <div class="col-md-3 col-6 mb-4">
                        <div class="card h-100 hover-lift">
                            @if ($product->image)
                                <img src="{{ asset('storage/' . $product->image) }}" class="card-img-top"
                                    alt="{{ $product->name }}" style="height: 180px; object-fit: cover;">
                            @else
                                <div
                                    style="height: 180px; background-color: #f8f9fa; display: flex; align-items: center; justify-content: center;">
                                    <span class="text-muted">Tidak Ada Gambar</span>
                                </div>
                            @endif
                            <div class="card-body">
                                <span class="badge bg-primary mb-2">{{ $product->category->name }}</span>
                                <h5 class="card-title mt-2">{{ $product->name }}</h5>
                                <p class="price fw-bold">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                                <form action="{{ route('cart.add') }}" method="POST" class="d-flex gap-2">
                                    @csrf
                                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                                    <input type="hidden" name="quantity" value="1">
                                    <button type="submit" class="btn btn-primary btn-sm flex-grow-1">
                                        <i class="bi bi-cart-plus me-1"></i> Tambah
                                    </button>
                                    <a href="{{ route('products.show', $product) }}"
                                        class="btn btn-outline-secondary btn-sm">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                </form>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="py-5">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <h2>Mengapa Memilih NumNum Tea?</h2>
                    <p class="lead">Kami memberikan pengalaman minuman terbaik untuk pelanggan</p>

                    <div class="d-flex mb-3">
                        <div class="me-3">
                            <i class="bi bi-check-circle-fill text-primary fs-3"></i>
                        </div>
                        <div>
                            <h5>Bahan Segar</h5>
                            <p>Kami hanya menggunakan bahan-bahan terbaik dan segar.</p>
                        </div>
                    </div>

                    <div class="d-flex mb-3">
                        <div class="me-3">
                            <i class="bi bi-check-circle-fill text-primary fs-3"></i>
                        </div>
                        <div>
                            <h5>Pelayanan Cepat</h5>
                            <p>Pesanan Anda akan disajikan dengan cepat tanpa mengorbankan kualitas.</p>
                        </div>
                    </div>

                    <div class="d-flex mb-3">
                        <div class="me-3">
                            <i class="bi bi-check-circle-fill text-primary fs-3"></i>
                        </div>
                        <div>
                            <h5>Pembayaran Aman</h5>
                            <p>Pembayaran aman melalui gateway pembayaran Midtrans.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <img src="{{ asset('img/numnum1.jpg') }}" alt="Gambar Makanan" class="img-fluid rounded shadow">
                </div>
            </div>
        </div>
    </section>

    <style>
        .hero-section {  
            position: relative;
            overflow: hidden;
        }

        .min-vh-60 {
            min-height: 60vh;
        }

        .rounded-pill {
            border-radius: 50rem !important;
        }

        .shadow {
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2) !important;
        }

        .hover-lift {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .hover-lift:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1) !important;
        }

        .price {
            color: var(--bs-primary);
        }

        @media (max-width: 768px) {
            .hero-section {
                text-align: center;
            }

            .d-flex {
                flex-direction: column;
                gap: 1rem !important;
            }

            .btn-lg {
                width: 100%;
            }
        }
    </style>
@endsection
