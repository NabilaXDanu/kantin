@extends('layouts.admin')

@section('title', 'Product Details')

@section('content')
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h6 class="m-0 font-weight-bold text-primary">Product Details</h6>
            <div>
                <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-primary btn-sm">
                    <i class="bi bi-pencil"></i> Edit
                </a>
                <form action="{{ route('admin.products.destroy', $product) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this product?')">
                        <i class="bi bi-trash"></i> Delete
                    </button>
                </form>
            </div>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-4">
                    <div class="border rounded p-3 text-center mb-4">
                        @if($product->image)
                            <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="img-fluid rounded">
                        @else
                            <img src="https://via.placeholder.com/300x200?text=No+Image" alt="No Image" class="img-fluid rounded">
                        @endif
                    </div>
                </div>
                <div class="col-md-8">
                    <h4>{{ $product->name }}</h4>
                    <p class="badge bg-info">{{ $product->category->name }}</p>
                    
                    <p class="h5 text-primary">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                    
                    <div class="mt-3">
                        <p class="mb-1"><strong>Status:</strong> 
                            @if($product->is_available)
                                <span class="badge bg-success">Available</span>
                            @else
                                <span class="badge bg-danger">Not Available</span>
                            @endif
                        </p>
                        <p class="mb-1"><strong>Created At:</strong> {{ $product->created_at->format('d M Y H:i') }}</p>
                        <p class="mb-1"><strong>Last Updated:</strong> {{ $product->updated_at->format('d M Y H:i') }}</p>
                    </div>
                    
                    <div class="mt-4">
                        <h5>Description</h5>
                        <p>{{ $product->description ?? 'No description available.' }}</p>
                    </div>
                </div>
            </div>
            
            <div class="d-flex justify-content-between mt-4">
                <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">
                    <i class="bi bi-arrow-left"></i> Back to Products
                </a>
                <a href="{{ route('products.show', $product) }}" class="btn btn-outline-primary" target="_blank">
                    <i class="bi bi-eye"></i> View on Site
                </a>
            </div>
        </div>
    </div>
@endsection