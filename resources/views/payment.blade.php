@extends('layouts.app')

@section('title', 'Pembayaran')

@section('content')
    <div class="container py-5">
        <h1 class="mb-4">Pembayaran</h1>
        <div class="alert alert-info">
            Silakan selesaikan pembayaran untuk pesanan #{{ $order->id }}.
        </div>
        <div class="card">
            <div class="card-body">
                <p><strong>Total:</strong> Rp {{ number_format($order->total_price, 0, ',', '.') }}</p>
                <div id="snap-container"></div>
            </div>
        </div>
        <div class="mt-3">
            <a href="{{ route('my.orders') }}" class="btn btn-secondary">Lihat Pesanan Saya</a>
        </div>
    </div>
@endsection

@section('scripts')
    <script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{ config('services.midtrans.client_key') }}"></script>
    <script>
        window.snap.pay('{{ $snapToken }}', {
            onSuccess: function(result) {
                console.log('Snap onSuccess:', result);
                window.location.href = '{{ route('midtrans.finish') }}?order_id=ORDER-{{ $order->id }}&transaction_id=' + result.transaction_id;
            },
            onPending: function(result) {
                console.log('Snap onPending:', result);
                window.location.href = '{{ route('midtrans.unfinish') }}?order_id=ORDER-{{ $order->id }}';
            },
            onError: function(result) {
                console.log('Snap onError:', result);
                window.location.href = '{{ route('midtrans.error') }}?order_id=ORDER-{{ $order->id }}';
            },
            onClose: function() {
                console.log('Snap closed');
                window.location.href = '{{ route('midtrans.unfinish') }}?order_id=ORDER-{{ $order->id }}';
            }
        });
    </script>
@endsection