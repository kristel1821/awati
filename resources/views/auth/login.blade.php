    @extends('layouts.app')

    @section('content')

    <div class="login-container d-flex align-items-center justify-content-center" 
        style="min-height: 100vh; background: linear-gradient(135deg, #FAFAFA 0%, #EFEBE9 100%); padding: 20px;">
        
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-5 col-lg-4">
                    
                    {{-- Login Card --}}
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
                                </svg>
                            </div>
                            
                            <h3 class="fw-bold text-white mb-1" style="font-size: 1.75rem;">Login</h3>
                            <p class="text-white-50 small mb-0">Welcome back to Awati Shop</p>
                        </div>
                        
                        {{-- Card Body --}}
                        <div class="card-body p-4 p-lg-5" style="background: #FAFAFA;">
                            
                            <form>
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
                                <div class="mb-3">
                                    <label class="form-label fw-semibold mb-2" style="color: #6D4C41;">
                                        Password
                                    </label>
                                    <input type="password" 
                                        class="form-control form-control-lg rounded-pill" 
                                        style="border: 2px solid #EFEBE9; background: white; padding: 12px 20px; transition: all 0.3s ease;"
                                        placeholder="Enter your password">
                                </div>
                                
                                {{-- Remember Me & Forgot Password --}}
                                <div class="d-flex justify-content-between align-items-center mb-4">
                                    <div class="form-check">
                                        <input type="checkbox" 
                                            class="form-check-input" 
                                            id="remember"
                                            style="border-color: #C8925A; cursor: pointer;">
                                        <label class="form-check-label small" for="remember" style="color: #A1887F;">
                                            Remember me
                                        </label>
                                    </div>
                                    <a href="#" class="small text-decoration-none" 
                                    style="color: #B85042; transition: color 0.3s ease;"
                                    onmouseover="this.style.color='#6D4C41'"
                                    onmouseout="this.style.color='#B85042'">
                                        Forgot Password?
                                    </a>
                                </div>
                                
                                {{-- Login Button --}}
                                <button class="btn w-100 rounded-pill fw-bold py-3 mb-4"
                                        style="background: #B85042; color: white; border: none; transition: all 0.3s ease; font-size: 1rem;"
                                        onmouseover="this.style.background='#6D4C41'; this.style.transform='translateY(-2px)'"
                                        onmouseout="this.style.background='#B85042'; this.style.transform='translateY(0)'">
                                    Login
                                </button>
                                
                                {{-- Divider --}}
                                <div class="position-relative my-4">
                                    <hr style="border-color: #EFEBE9;">
                                    <span class="position-absolute top-50 start-50 translate-middle px-3 small" 
                                        style="background: #FAFAFA; color: #A1887F;">
                                        OR
                                    </span>
                                </div>
                                
                                {{-- Register Link --}}
                                <p class="text-center mb-0" style="color: #A1887F;">
                                    Don't have an account?
                                    <a href="/register" class="fw-semibold text-decoration-none" 
                                    style="color: #B85042; transition: color 0.3s ease;"
                                    onmouseover="this.style.color='#6D4C41'"
                                    onmouseout="this.style.color='#B85042'">
                                        Register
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
                                Mangyan Heritage · Mansalay, Oriental Mindoro
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @endsection

    @push('styles')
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
        }
    </style>
    @endpush