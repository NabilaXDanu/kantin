@extends('layouts.admin')

@section('title', 'Category Details')

@section('content')
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h6 class="m-0 font-weight-bold text-primary">Category Details</h6>
            <div>
                <a href="{{ route('admin.categories.edit', $category) }}" class="btn btn-primary btn-sm">
                    <i class="bi bi-pencil"></i> Edit
                </a>
                <form action="{{ route('admin.categories.destroy', $category) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this category?')">
                        <i class="bi bi-trash"></i> Delete
                    </button>
                </form>
            </div>
        </div>
        <div class="card-body">
            <p><strong>Name:</strong> {{ $category->name }}</p>
            <p><strong>Slug:</strong> {{ $category->slug }}</p>
            <p><strong>Created At:</strong> {{ $category->created_at->format('d M Y H:i') }}</p>
            <p><strong>Last Updated:</strong> {{ $category->updated_at->format('d M Y H:i') }}</p>

            <div class="d-flex justify-content-between mt-4">
                <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary">
                    <i class="bi bi-arrow-left"></i> Back to Categories
                </a>
                <a href="{{ route('products.index', ['category' => $category->slug]) }}" class="btn btn-outline-primary" target="_blank">
                    <i class="bi bi-eye"></i> View Products
                </a>
            </div>
        </div>
    </div>
@endsection