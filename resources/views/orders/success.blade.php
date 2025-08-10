@extends('layouts.app')

@section('title', 'Pesanan Berhasil')

@section('content')
    <div class="container py-5">
        <h1 class="mb-4">Pesanan Berhasil!</h1>
        <div class="alert alert-success">
            Terima kasih atas pesanan Anda! ID Pesanan Anda adalah #{{ $order->id }}.
        </div>
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Detail Pesanan</h5>
            </div>
            <div class="card-body">
                <p><strong>ID Pesanan:</strong> {{ $order->id }}</p>
                <p><strong>Total:</strong> Rp {{ number_format($order->total_price, 0, ',', '.') }}</p>
                <p><strong>Metode Pembayaran:</strong> {{ ucfirst($order->payment_method) }}</p>
                <p><strong>Status:</strong> {{ ucfirst($order->status) }}</p>
                <p><strong>Status Pembayaran:</strong> {{ ucfirst($order->payment_status) }}</p>

                <h6>Item Pesanan:</h6>
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Produk</th>
                            <th>Harga</th>
                            <th>Jumlah</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($order->items as $item)
                            <tr>
                                <td>{{ $item->product ? $item->product->name : 'Produk tidak tersedia' }}</td>
                                <td>Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                                <td>{{ $item->quantity }}</td>
                                <td>Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                <div class="mt-3">
                    <a href="{{ route('my.orders') }}" class="btn btn-primary">Lihat Pesanan Saya</a>
                    <a href="{{ route('home') }}" class="btn btn-secondary">Lanjut Belanja</a>
                </div>
            </div>
        </div>
    </div>
@endsection