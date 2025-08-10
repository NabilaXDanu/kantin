@extends('layouts.app')

@section('title', $product->name . ' - Modern Canteen')

@section('content')
    <div class="container py-5">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                <li class="breadcrumb-item"><a href="{{ route('products.index') }}">Menu</a></li>
                <li class="breadcrumb-item"><a href="{{ route('products.index', ['category' => $product->category->slug]) }}">{{ $product->category->name }}</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ $product->name }}</li>
            </ol>
        </nav>
        
        <div class="row">
            <div class="col-md-5">
                <div class="card border-0 shadow-sm">
                    @if($product->image)
                        <img src="{{ asset('storage/' . $product->image) }}" class="img-fluid rounded" alt="{{ $product->name }}">
                    @else
                        <img src="https://via.placeholder.com/600x400?text=No+Image" class="img-fluid rounded" alt="No Image">
                    @endif
                </div>
            </div>
            
            <div class="col-md-7">
                <h1 class="mb-3">{{ $product->name }}</h1>
                <span class="category-badge mb-3 d-inline-block">{{ $product->category->name }}</span>
                
                <h3 class="price mb-4">Rp {{ number_format($product->price, 0, ',', '.') }}</h3>
                
                <div class="mb-4">
                    <h5>Description:</h5>
                    <p>{{ $product->description ?? 'No description available.' }}</p>
                </div>
                
                <form action="{{ route('cart.add') }}" method="POST">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                    
                    <div class="d-flex align-items-center mb-4">
                        <label for="quantity" class="me-3">Quantity:</label>
                        <div class="input-group" style="width: 150px;">
                            <button type="button" class="btn btn-outline-secondary" id="decrement">
                                <i class="bi bi-dash"></i>
                            </button>
                            <input type="number" class="form-control text-center" id="quantity" name="quantity" value="1" min="1">
                            <button type="button" class="btn btn-outline-secondary" id="increment">
                                <i class="bi bi-plus"></i>
                            </button>
                        </div>
                    </div>
                    
                    <button type="submit" class="btn btn-primary btn-lg">
                        <i class="bi bi-cart-plus"></i> Add to Cart
                    </button>
                </form>
            </div>
        </div>
        
        <hr class="my-5">
        
        <div class="row">
            <div class="col-12">
                <h3 class="mb-4">Related Products</h3>
                
                <div class="row">
                    @foreach($relatedProducts as $relatedProduct)
                        <div class="col-md-3 col-6 mb-4">
                            <div class="card h-100">
                                @if($relatedProduct->image)
                                    <img src="{{ asset('storage/' . $relatedProduct->image) }}" class="card-img-top" alt="{{ $relatedProduct->name }}">
                                @else
                                    <img src="https://via.placeholder.com/300x200?text=No+Image" class="card-img-top" alt="No Image">
                                @endif
                                <div class="card-body">
                                    <span class="category-badge">{{ $relatedProduct->category->name }}</span>
                                    <h5 class="card-title mt-2">{{ $relatedProduct->name }}</h5>
                                    <p class="price">Rp {{ number_format($relatedProduct->price, 0, ',', '.') }}</p>
                                    <form action="{{ route('cart.add') }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="product_id" value="{{ $relatedProduct->id }}">
                                        <input type="hidden" name="quantity" value="1">
                                        <button type="submit" class="btn btn-primary btn-sm">
                                            <i class="bi bi-cart-plus"></i> Add to Cart
                                        </button>
                                        <a href="{{ route('products.show', $relatedProduct) }}" class="btn btn-outline-secondary btn-sm">
                                            <i class="bi bi-eye"></i> View
                                        </a>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
<script>
    document.getElementById('increment').addEventListener('click', function() {
        var quantityInput = document.getElementById('quantity');
        quantityInput.value = parseInt(quantityInput.value) + 1;
    });
    
    document.getElementById('decrement').addEventListener('click', function() {
        var quantityInput = document.getElementById('quantity');
        if (parseInt(quantityInput.value) > 1) {
            quantityInput.value = parseInt(quantityInput.value) - 1;
        }
    });
</script>
@endsection