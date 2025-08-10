@extends('layouts.app')

@section('title', 'Register')

@section('content')
<div class="container-fluid">
    <div class="row min-vh-100">
        <!-- Left Side - Registration Form -->
        <div class="col-lg-6 d-flex align-items-center justify-content-center" style="background-color: #f8f9fa;">
            <div class="w-100 px-4" style="max-width: 450px;">
                <!-- Logo/Branding -->
                <div class="text-center mb-5">
                    <div class="mb-4">
                        <i class="bi bi-shop-window" style="font-size: 2.5rem; color: #343a40;"></i>
                    </div>
                    <h2 class="fw-bold mb-2" style="color: #212529;">Join Kantin Digital</h2>
                    <p class="text-muted">Create your account to get started</p>
                </div>

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('register') }}" class="needs-validation" novalidate>
                    @csrf
                    <div class="mb-3">
                        <label for="name" class="form-label fw-medium" style="color: #495057;">Full Name</label>
                        <div class="input-group">
                            <span class="input-group-text" style="background-color: #e9ecef; border-color: #dee2e6;">
                                <i class="bi bi-person-fill" style="color: #6c757d;"></i>
                            </span>
                            <input type="text" class="form-control border-start-0" id="name" name="name" 
                                   value="{{ old('name') }}" required placeholder="Your full name" style="border-color: #dee2e6;">
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="email" class="form-label fw-medium" style="color: #495057;">Email Address</label>
                        <div class="input-group">
                            <span class="input-group-text" style="background-color: #e9ecef; border-color: #dee2e6;">
                                <i class="bi bi-envelope-fill" style="color: #6c757d;"></i>
                            </span>
                            <input type="email" class="form-control border-start-0" id="email" name="email" 
                                   value="{{ old('email') }}" required placeholder="your@email.com" style="border-color: #dee2e6;">
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="password" class="form-label fw-medium" style="color: #495057;">Password</label>
                        <div class="input-group">
                            <span class="input-group-text" style="background-color: #e9ecef; border-color: #dee2e6;">
                                <i class="bi bi-lock-fill" style="color: #6c757d;"></i>
                            </span>
                            <input type="password" class="form-control border-start-0" id="password" 
                                   name="password" required placeholder="••••••••" style="border-color: #dee2e6;">
                        </div>
                    </div>
                    
                    <div class="mb-4">
                        <label for="password_confirmation" class="form-label fw-medium" style="color: #495057;">Confirm Password</label>
                        <div class="input-group">
                            <span class="input-group-text" style="background-color: #e9ecef; border-color: #dee2e6;">
                                <i class="bi bi-lock-fill" style="color: #6c757d;"></i>
                            </span>
                            <input type="password" class="form-control border-start-0" id="password_confirmation" 
                                   name="password_confirmation" required placeholder="••••••••" style="border-color: #dee2e6;">
                        </div>
                    </div>
                    
                    <button type="submit" class="btn w-100 py-3 mb-3 fw-medium rounded-pill" style="background-color: #343a40; color: white; border: none;">
                        Register <i class="bi bi-person-plus ms-1"></i>
                    </button>
                    
                    <div class="text-center mt-4 pt-3 border-top" style="border-color: #dee2e6 !important;">
                        <p class="text-muted">Already have an account? 
                            <a href="{{ route('login') }}" class="text-decoration-none fw-medium" style="color: #495057;">Sign in</a>
                        </p>
                    </div>
                </form>
            </div>
        </div>
        
        <!-- Right Side - Kantin Image -->
        <div class="col-lg-6 d-none d-lg-block p-0 position-relative">
            <div class="bg-cover h-100" style="background-image: url('https://images.unsplash.com/photo-1606787366850-de6330128bfc?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80');">
                <div class="position-absolute top-0 start-0 w-100 h-100" style="background: rgba(0, 0, 0, 0.6);"></div>
                <div class="position-absolute top-50 start-50 translate-middle w-75 text-center text-white">
                    <div class="mb-4">
                        <i class="bi bi-shop-window" style="font-size: 3rem;"></i>
                    </div>
                    <h1 class="display-4 fw-bold mb-3">Kantin Digital</h1>
                    <p class="fs-5 mb-4">Join our digital canteen community</p>
                    <div class="d-flex justify-content-center gap-3">
                        <div class="bg-white rounded-circle p-2" style="width: 10px; height: 10px;"></div>
                        <div class="bg-white opacity-25 rounded-circle p-2" style="width: 10px; height: 10px;"></div>
                        <div class="bg-white opacity-25 rounded-circle p-2" style="width: 10px; height: 10px;"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .bg-cover {
        background-size: cover;
        background-position: center;
    }
    .min-vh-100 {
        min-height: 100vh;
    }
    .form-control:focus {
        box-shadow: 0 0 0 0.25rem rgba(108, 117, 125, 0.25);
        border-color: #adb5bd;
    }
    body {
        color: #212529;
    }
</style>

<!-- Bootstrap Icons -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css">

<script>
// Example validation script (optional)
(function() {
    'use strict';
    window.addEventListener('load', function() {
        var forms = document.getElementsByClassName('needs-validation');
        var validation = Array.prototype.filter.call(forms, function(form) {
            form.addEventListener('submit', function(event) {
                if (form.checkValidity() === false) {
                    event.preventDefault();
                    event.stopPropagation();
                }
                form.classList.add('was-validated');
            }, false);
        });
    }, false);
})();
</script>
@endsection