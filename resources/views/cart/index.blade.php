@extends('layouts.app')

@section('title', 'Your Cart - Modern Canteen')

@section('content')
    <div class="container py-5">
        <h1 class="mb-4">Your Cart</h1>
        
        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif
        
        @if(session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif
        
        @if(empty($cart))
            <div class="alert alert-info">
                Your cart is empty. <a href="{{ route('products.index') }}">Continue shopping</a>
            </div>
        @else
            <div class="row">
                <div class="col-md-8">
                    <div class="card shadow-sm mb-4">
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th>Product</th>
                                            <th>Price</th>
                                            <th>Quantity</th>
                                            <th>Subtotal</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @php $total = 0 @endphp
                                        @foreach($cart as $id => $details)
                                            @php $total += $details['price'] * $details['quantity'] @endphp
                                            <tr>
                                                <td class="align-middle">
                                                    <div class="d-flex align-items-center">
                                                        @if($details['image'])
                                                            <img src="{{ asset('storage/' . $details['image']) }}" alt="{{ $details['name'] }}" style="width: 50px; height: 50px; object-fit: cover;" class="me-3 rounded">
                                                        @else
                                                            <img src="https://via.placeholder.com/50?text=No+Image" alt="No Image" class="me-3 rounded">
                                                        @endif
                                                        <div>
                                                            <h6 class="mb-0">{{ $details['name'] }}</h6>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td class="align-middle">Rp {{ number_format($details['price'], 0, ',', '.') }}</td>
                                                <td class="align-middle">
                                                    <form action="{{ route('cart.update') }}" method="POST">
                                                        @csrf
                                                        <input type="hidden" name="product_id" value="{{ $id }}">
                                                        <div class="input-group" style="width: 120px;">
                                                            <button type="button" class="btn btn-sm btn-outline-secondary decrement">
                                                                <i class="bi bi-dash"></i>
                                                            </button>
                                                            <input type="number" class="form-control form-control-sm text-center quantity" name="quantity" value="{{ $details['quantity'] }}" min="1">
                                                            <button type="button" class="btn btn-sm btn-outline-secondary increment">
                                                                <i class="bi bi-plus"></i>
                                                            </button>
                                                        </div>
                                                        <button type="submit" class="btn btn-sm btn-primary mt-2">Update</button>
                                                    </form>
                                                </td>
                                                <td class="align-middle">Rp {{ number_format($details['price'] * $details['quantity'], 0, ',', '.') }}</td>
                                                <td class="align-middle">
                                                    <form action="{{ route('cart.remove') }}" method="POST">
                                                        @csrf
                                                        <input type="hidden" name="product_id" value="{{ $id }}">
                                                        <button type="submit" class="btn btn-sm btn-danger">
                                                            <i class="bi bi-trash"></i>
                                                        </button>
                                                    </form>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    
                    <div class="d-flex justify-content-between">
                        <a href="{{ route('products.index') }}" class="btn btn-outline-primary">
                            <i class="bi bi-arrow-left"></i> Continue Shopping
                        </a>
                        
                        <form action="{{ route('cart.clear') }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-outline-danger">
                                <i class="bi bi-trash"></i> Clear Cart
                            </button>
                        </form>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="card shadow-sm">
                        <div class="card-header bg-primary text-white">
                            <h5 class="mb-0">Order Summary</h5>
                        </div>
                        <div class="card-body">
                            <div class="d-flex justify-content-between mb-3">
                                <span>Subtotal:</span>
                                <span>Rp {{ number_format($total, 0, ',', '.') }}</span>
                            </div>
                            <hr>
                            <div class="d-flex justify-content-between mb-3">
                                <span class="fw-bold">Total:</span>
                                <span class="fw-bold">Rp {{ number_format($total, 0, ',', '.') }}</span>
                            </div>
                            
                            <a href="{{ route('cekout') }}" class="btn btn-primary w-100">
                                Proceed to Checkout <i class="bi bi-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>
@endsection

@section('scripts')
<script>
    document.querySelectorAll('.increment').forEach(function(btn) {
        btn.addEventListener('click', function() {
            var input = this.parentElement.querySelector('.quantity');
            input.value = parseInt(input.value) + 1;
        });
    });
    
    document.querySelectorAll('.decrement').forEach(function(btn) {
        btn.addEventListener('click', function() {
            var input = this.parentElement.querySelector('.quantity');
            if (parseInt(input.value) > 1) {
                input.value = parseInt(input.value) - 1;
            }
        });
    });
</script>
@endsection