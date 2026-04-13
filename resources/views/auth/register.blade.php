@extends('layouts.app')

@section('content')

<div class="register-container d-flex align-items-center justify-content-center" 
     style="min-height: 100vh; background: linear-gradient(135deg, #FAFAFA 0%, #EFEBE9 100%); padding: 20px;">
    
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">
                
                {{-- Register Card --}}
                <div class="card border-0 shadow-lg" style="border-radius: 28px; overflow: hidden;">
                    
                    {{-- Card Header with Mangyan Pattern --}}
                    <div class="card-header text-center border-0 py-4" 
                         style="background: linear-gradient(135deg, #6D4C41 0%, #4a3227 100%);">
                        
                        {{-- Decorative Pattern --}}
                        <div class="d-flex justify-content-center gap-2 mb-3">
                            <span style="width: 35px; height: 2px; background: #C8925A;"></span>
                            <span style="width: 15px; height: 2px; background: #C8925A;"></span>
                            <span style="width: 35px; height: 2px; background: #C8925A;"></span>
                        </div>
                        
                        {{-- Pakudos Icon --}}
                        <div class="mx-auto mb-3" style="width: 65px; height: 65px; background: rgba(255,255,255,0.1); border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                            <svg width="32" height="32" viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <rect x="45" y="10" width="10" height="80" fill="#C8925A"/>
                                <rect x="10" y="45" width="80" height="10" fill="#C8925A"/>
                                <circle cx="50" cy="50" r="8" fill="#EFEBE9"/>
                                <rect x="25" y="25" width="6" height="6" fill="#D7CCC8"/>
                                <rect x="69" y="25" width="6" height="6" fill="#D7CCC8"/>
                                <rect x="25" y="69" width="6" height="6" fill="#D7CCC8"/>
                                <rect x="69" y="69" width="6" height="6" fill="#D7CCC8"/>
                            </svg>
                        </div>
                        
                        <h3 class="fw-bold text-white mb-1" style="font-size: 1.75rem;">Create Account</h3>
                        <p class="text-white-50 small mb-0">Join the Mangyan Crafts community</p>
                    </div>
                    
                    {{-- Card Body --}}
                    <div class="card-body p-4 p-lg-5" style="background: #FAFAFA;">
                        
                        <form>
                            {{-- Full Name Field --}}
                            <div class="mb-4">
                                <label class="form-label fw-semibold mb-2" style="color: #6D4C41;">
                                    Full Name
                                </label>
                                <input type="text" 
                                       class="form-control form-control-lg rounded-pill" 
                                       style="border: 2px solid #EFEBE9; background: white; padding: 12px 20px; transition: all 0.3s ease;"
                                       placeholder="Enter your full name">
                            </div>
                            
                            {{-- Email Field --}}
                            <div class="mb-4">
                                <label class="form-label fw-semibold mb-2" style="color: #6D4C41;">
                                    Email Address
                                </label>
                                <input type="email" 
                                       class="form-control form-control-lg rounded-pill" 
                                       style="border: 2px solid #EFEBE9; background: white; padding: 12px 20px; transition: all 0.3s ease;"
                                       placeholder="your@email.com">
                            </div>
                            
                            {{-- Password Field --}}
                            <div class="mb-4">
                                <label class="form-label fw-semibold mb-2" style="color: #6D4C41;">
                                    Password
                                </label>
                                <input type="password" 
                                       class="form-control form-control-lg rounded-pill" 
                                       style="border: 2px solid #EFEBE9; background: white; padding: 12px 20px; transition: all 0.3s ease;"
                                       placeholder="Create a password">
                            </div>
                            
                            {{-- Confirm Password Field --}}
                            <div class="mb-4">
                                <label class="form-label fw-semibold mb-2" style="color: #6D4C41;">
                                    Confirm Password
                                </label>
                                <input type="password" 
                                       class="form-control form-control-lg rounded-pill" 
                                       style="border: 2px solid #EFEBE9; background: white; padding: 12px 20px; transition: all 0.3s ease;"
                                       placeholder="Confirm your password">
                            </div>
                            
                            {{-- Terms & Conditions --}}
                            <div class="form-check mb-4">
                                <input type="checkbox" 
                                       class="form-check-input" 
                                       id="terms"
                                       style="border-color: #C8925A; cursor: pointer;">
                                <label class="form-check-label small" for="terms" style="color: #A1887F;">
                                    I agree to the <a href="#" class="text-decoration-none" style="color: #B85042;">Terms of Service</a> and <a href="#" class="text-decoration-none" style="color: #B85042;">Privacy Policy</a>
                                </label>
                            </div>
                            
                            {{-- Register Button --}}
                            <button class="btn w-100 rounded-pill fw-bold py-3 mb-4"
                                    style="background: #B85042; color: white; border: none; transition: all 0.3s ease; font-size: 1rem;"
                                    onmouseover="this.style.background='#6D4C41'; this.style.transform='translateY(-2px)'"
                                    onmouseout="this.style.background='#B85042'; this.style.transform='translateY(0)'">
                                Create Account
                            </button>
                            
                            {{-- Divider --}}
                            <div class="position-relative my-4">
                                <hr style="border-color: #EFEBE9;">
                                <span class="position-absolute top-50 start-50 translate-middle px-3 small" 
                                      style="background: #FAFAFA; color: #A1887F;">
                                    OR
                                </span>
                            </div>
                            
                            {{-- Social Registration --}}
                            <div class="d-flex gap-3 mb-4">
                                <button type="button" 
                                        class="btn w-50 rounded-pill py-2 d-flex align-items-center justify-content-center gap-2"
                                        style="background: #EFEBE9; color: #6D4C41; transition: all 0.3s ease; border: none;"
                                        onmouseover="this.style.background='#E0D5CF'"
                                        onmouseout="this.style.background='#EFEBE9'">
                                    <i class="bi bi-google"></i> Google
                                </button>
                                <button type="button" 
                                        class="btn w-50 rounded-pill py-2 d-flex align-items-center justify-content-center gap-2"
                                        style="background: #EFEBE9; color: #6D4C41; transition: all 0.3s ease; border: none;"
                                        onmouseover="this.style.background='#E0D5CF'"
                                        onmouseout="this.style.background='#EFEBE9'">
                                    <i class="bi bi-facebook"></i> Facebook
                                </button>
                            </div>
                            
                            {{-- Login Link --}}
                            <p class="text-center mb-0" style="color: #A1887F;">
                                Already have an account?
                                <a href="/login" class="fw-semibold text-decoration-none" 
                                   style="color: #B85042; transition: color 0.3s ease;"
                                   onmouseover="this.style.color='#6D4C41'"
                                   onmouseout="this.style.color='#B85042'">
                                    Sign in
                                </a>
                            </p>
                        </form>
                    </div>
                    
                    {{-- Card Footer --}}
                    <div class="card-footer border-0 py-3 text-center" 
                         style="background: #EFEBE9;">
                        <div class="d-flex justify-content-center gap-2 mb-2">
                            <span style="width: 25px; height: 2px; background: #C8925A;"></span>
                            <span style="width: 10px; height: 2px; background: #C8925A;"></span>
                            <span style="width: 25px; height: 2px; background: #C8925A;"></span>
                        </div>
                        <p class="small mb-0" style="color: #A1887F;">
                            <i class="bi bi-tree me-1"></i> Mangyan Heritage · Mansalay, Oriental Mindoro
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@push('styles')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<style>
    /* Input focus styling */
    .form-control:focus {
        border-color: #C8925A !important;
        box-shadow: 0 0 0 3px rgba(200, 146, 90, 0.2) !important;
        outline: none;
    }
    
    /* Checkbox styling */
    .form-check-input:checked {
        background-color: #B85042;
        border-color: #B85042;
    }
    
    .form-check-input:focus {
        border-color: #C8925A;
        box-shadow: 0 0 0 2px rgba(200, 146, 90, 0.25);
    }
    
    /* Smooth transitions */
    .btn, a, .form-control {
        transition: all 0.3s ease;
    }
    
    /* Responsive */
    @media (max-width: 576px) {
        .card-body {
            padding: 1.5rem !important;
        }
        
        .social-login-text {
            font-size: 0.8rem;
        }
    }
</style>
@endpush