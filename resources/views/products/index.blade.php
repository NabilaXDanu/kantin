@extends('layouts.app')

@section('title', 'Menu - Modern Canteen')

@section('content')
    <div class="container py-5">
        <div class="row">
            <div class="col-md-3">
                <div class="card mb-4">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">Categories</h5>
                    </div>
                    <div class="card-body">
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item">
                                <a href="{{ route('products.index') }}" class="text-decoration-none {{ !request()->has('category') ? 'fw-bold text-primary' : 'text-dark' }}">
                                    All Categories
                                </a>
                            </li>
                            @foreach($categories as $category)
                                <li class="list-group-item">
                                    <a href="{{ route('products.index', ['category' => $category->slug]) }}" class="text-decoration-none {{ request('category') == $category->slug ? 'fw-bold text-primary' : 'text-dark' }}">
                                        {{ $category->name }} ({{ $category->products_count }})
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
            
            <div class="col-md-9">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2>Menu {{ request('category') ? '- ' . ucfirst(request('category')) : '' }}</h2>
                    @if(request('search'))
                        <p>Search results for: "{{ request('search') }}"</p>
                    @endif
                </div>
                
                @if($products->isEmpty())
                    <div class="alert alert-info">
                        No products found. Please try another search or category.
                    </div>
                @else
                    <div class="row">
                        @foreach($products as $product)
                            <div class="col-md-4 col-6 mb-4">
                                <div class="card h-100">
                                    @if($product->image)
                                        <img src="{{ asset('storage/' . $product->image) }}" class="card-img-top" alt="{{ $product->name }}">
                                    @else
                                        <img src="https://via.placeholder.com/300x200?text=No+Image" class="card-img-top" alt="No Image">
                                    @endif
                                    <div class="card-body">
                                        <span class="category-badge">{{ $product->category->name }}</span>
                                        <h5 class="card-title mt-2">{{ $product->name }}</h5>
                                        <p class="price">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                                        <form action="{{ route('cart.add') }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="product_id" value="{{ $product->id }}">
                                            <input type="hidden" name="quantity" value="1">
                                            <button type="submit" class="btn btn-primary btn-sm">
                                                <i class="bi bi-cart-plus"></i> Add to Cart
                                            </button>
                                            <a href="{{ route('products.show', $product) }}" class="btn btn-outline-secondary btn-sm">
                                                <i class="bi bi-eye"></i> View
                                            </a>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    
                    <div class="d-flex justify-content-center mt-4">
                        {{ $products->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection