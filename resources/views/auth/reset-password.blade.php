@extends('layouts.app')

@section('title', 'Reset Password')

@section('content')
<div class="container-fluid min-vh-100">
    <div class="row min-vh-100">
        <!-- Left Side - Form -->
        <div class="col-lg-6 d-flex align-items-center justify-content-center bg-light">
            <div class="w-100 px-4" style="max-width: 450px;">
                <!-- Logo/Branding -->
                <div class="text-center mb-5">
                    <div class="mb-4">
                        <i class="bi bi-lock-fill" style="font-size: 2.5rem; color: #343a40;"></i>
                    </div>
                    <h2 class="fw-bold mb-2" style="color: #212529;">Create New Password</h2>
                    <p class="text-muted">Enter your new password below</p>
                </div>

                <form method="POST" action="{{ route('password.update') }}">
                    @csrf
                    <input type="hidden" name="token" value="{{ $token }}">

                    <div class="mb-4">
                        <label for="email" class="form-label fw-medium" style="color: #495057;">Email Address</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light">
                                <i class="bi bi-envelope-fill" style="color: #6c757d;"></i>
                            </span>
                            <input type="email" class="form-control border-start-0" id="email" name="email" 
                                   value="{{ $email ?? old('email') }}" required readonly style="border-color: #dee2e6; background-color: #f8f9fa;">
                        </div>
                        @error('email')
                            <div class="text-danger small mt-2">
                                <i class="bi bi-exclamation-circle-fill me-1"></i> {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="password" class="form-label fw-medium" style="color: #495057;">New Password</label>
                        <div class="input-group position-relative">
                            <span class="input-group-text bg-light">
                                <i class="bi bi-lock-fill" style="color: #6c757d;"></i>
                            </span>
                            <input type="password" class="form-control border-start-0" id="password" 
                                   name="password" required placeholder="••••••••" style="border-color: #dee2e6;">
                            <button type="button" class="btn btn-link position-absolute end-0 top-50 translate-middle-y me-2" 
                                    onclick="togglePassword('password')" style="z-index: 5;">
                                <i class="bi bi-eye-fill text-secondary"></i>
                            </button>
                        </div>
                        @error('password')
                            <div class="text-danger small mt-2">
                                <i class="bi bi-exclamation-circle-fill me-1"></i> {{ $message }}
                            </div>
                        @enderror
                        <div class="form-text">Minimum 8 characters with at least one number</div>
                    </div>

                    <div class="mb-4">
                        <label for="password_confirmation" class="form-label fw-medium" style="color: #495057;">Confirm Password</label>
                        <div class="input-group position-relative">
                            <span class="input-group-text bg-light">
                                <i class="bi bi-lock-fill" style="color: #6c757d;"></i>
                            </span>
                            <input type="password" class="form-control border-start-0" id="password_confirmation" 
                                   name="password_confirmation" required placeholder="••••••••" style="border-color: #dee2e6;">
                            <button type="button" class="btn btn-link position-absolute end-0 top-50 translate-middle-y me-2" 
                                    onclick="togglePassword('password_confirmation')" style="z-index: 5;">
                                <i class="bi bi-eye-fill text-secondary"></i>
                            </button>
                        </div>
                    </div>
                    
                    <button type="submit" class="btn w-100 py-3 mb-3 fw-medium rounded-pill" style="background-color: #343a40; color: white; border: none;">
                        <i class="bi bi-arrow-repeat me-2"></i> Reset Password
                    </button>
                    
                    <div class="text-center mt-4 pt-3 border-top" style="border-color: #dee2e6 !important;">
                        <p class="text-muted">Remember your password? 
                            <a href="{{ route('login') }}" class="text-decoration-none fw-medium" style="color: #495057;">Sign in</a>
                        </p>
                    </div>
                </form>
            </div>
        </div>
        
        <!-- Right Side - Image -->
        <div class="col-lg-6 d-none d-lg-block p-0 position-relative">
            <div class="bg-cover h-100" style="background-image: url('https://images.unsplash.com/photo-1606787366850-de6330128bfc?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80');">
                <div class="position-absolute top-0 start-0 w-100 h-100" style="background: rgba(0, 0, 0, 0.6);"></div>
                <div class="position-absolute top-50 start-50 translate-middle w-75 text-center text-white">
                    <div class="mb-4">
                        <i class="bi bi-shop-window" style="font-size: 3rem;"></i>
                    </div>
                    <h1 class="display-4 fw-bold mb-3">Kantin Digital</h1>
                    <p class="fs-5 mb-4">Experience the future of campus dining</p>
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
</style>

<!-- Bootstrap Icons -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css">

<script>
    function togglePassword(fieldId) {
        const field = document.getElementById(fieldId);
        const icon = field.parentElement.querySelector('i');
        
        if (field.type === 'password') {
            field.type = 'text';
            icon.classList.replace('bi-eye-fill', 'bi-eye-slash-fill');
        } else {
            field.type = 'password';
            icon.classList.replace('bi-eye-slash-fill', 'bi-eye-fill');
        }
    }
</script>
@endsection