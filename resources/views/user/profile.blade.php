@extends('layouts.user')

@section('content')

<div class="profile-page" style="background: linear-gradient(135deg, #FAFAFA 0%, #EFEBE9 100%); min-height: 100vh; padding: 40px 0;">
    <div >
        <div class="row">
            <div >
                <!-- Profile Card -->
                <div class="card border-0 shadow-lg" style="border-radius: 28px; overflow: hidden;">
                    
                    <!-- Header Background with Cover Image -->
                    <div style="background: linear-gradient(135deg, #6D4C41 0%, #4a3227 100%); height: 120px; position: relative;">
                        <div class="position-absolute bottom-0 end-0 m-3">
                            <button class="btn btn-sm rounded-pill" style="background: rgba(255,255,255,0.2); color: white; border: none;">
                                <i class="bi bi-camera me-1"></i> Change Cover
                            </button>
                        </div>
                    </div>

                    <!-- Profile Content -->
                    <div class="p-4 p-lg-5">
                        <!-- Profile Image and Name -->
                        <div class="text-center mb-4">
                            <div class="position-relative d-inline-block mx-auto" style="margin-top: -80px;">
                                <div class="mx-auto" style="width: 130px; height: 130px; background: #EFEBE9; border-radius: 50%; display: flex; align-items: center; justify-content: center; border: 5px solid #C8925A; box-shadow: 0 5px 15px rgba(0,0,0,0.1);">
                                    <i class="bi bi-person-fill fs-1" style="color: #6D4C41; font-size: 3rem;"></i>
                                </div>
                                <button class="btn btn-sm rounded-circle position-absolute bottom-0 end-0" style="background: #B85042; color: white; width: 35px; height: 35px; border: 2px solid white;">
                                    <i class="bi bi-camera-fill" style="font-size: 14px;"></i>
                                </button>
                            </div>
                            <h2 class="fw-bold mt-3" style="color: #6D4C41;">{{ $user->name }}</h2>
                            <div class="d-flex justify-content-center gap-2 align-items-center">
                                <span class="badge rounded-pill px-3 py-1" style="background: #EFEBE9; color: #6D4C41;">
                                    <i class="bi bi-person-badge me-1"></i> Customer
                                </span>
                                <span class="badge rounded-pill px-3 py-1" style="background: #A5D6A7; color: #2E5E2E;">
                                    <i class="bi bi-check-circle-fill me-1"></i> Active
                                </span>
                            </div>
                        </div>

                        <!-- Stats Row -->
                        <div class="row g-3 mb-5">
                            <div class="col-md-4">
                                <div class="text-center p-3" style="background: #FAFAFA; border-radius: 16px;">
                                    <i class="bi bi-bag-check fs-2" style="color: #C8925A;"></i>
                                    <h4 class="fw-bold mt-2 mb-0" style="color: #B85042;">12</h4>
                                    <small style="color: #A1887F;">Total Orders</small>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="text-center p-3" style="background: #FAFAFA; border-radius: 16px;">
                                    <i class="bi bi-heart fs-2" style="color: #C8925A;"></i>
                                    <h4 class="fw-bold mt-2 mb-0" style="color: #B85042;">5</h4>
                                    <small style="color: #A1887F;">Wishlist Items</small>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="text-center p-3" style="background: #FAFAFA; border-radius: 16px;">
                                    <i class="bi bi-star fs-2" style="color: #C8925A;"></i>
                                    <h4 class="fw-bold mt-2 mb-0" style="color: #B85042;">8</h4>
                                    <small style="color: #A1887F;">Reviews Given</small>
                                </div>
                            </div>
                        </div>

                        <!-- Profile Information Sections -->
                        <div class="row g-4 mb-5">
                            
                            <!-- Personal Information -->
                            <div class="col-md-6">
                                <div class="section-header mb-3">
                                    <h5 class="fw-bold" style="color: #6D4C41;">
                                        <i class="bi bi-person-circle me-2" style="color: #C8925A;"></i>
                                        Personal Information
                                    </h5>
                                    <div style="width: 50px; height: 2px; background: #C8925A;"></div>
                                </div>
                                
                                <div class="info-card" style="background: #FAFAFA; border-radius: 16px; padding: 15px;">
                                    <div class="mb-3">
                                        <small class="text-muted d-block mb-1" style="color: #A1887F;">Full Name</small>
                                        <p class="fw-semibold mb-0" style="color: #6D4C41;">{{ $user->name }}</p>
                                    </div>
                                    <div class="mb-3">
                                        <small class="text-muted d-block mb-1" style="color: #A1887F;">Email Address</small>
                                        <p class="fw-semibold mb-0" style="color: #6D4C41;">{{ $user->email }}</p>
                                        @if ($user->email_verified_at)
                                            <span class="badge mt-1" style="background: #A5D6A7; color: #2E5E2E; font-size: 10px;">
                                                <i class="bi bi-check-circle-fill me-1"></i> Verified
                                            </span>
                                        @else
                                            <span class="badge mt-1" style="background: #FFE5B4; color: #C8925A; font-size: 10px;">
                                                <i class="bi bi-exclamation-circle me-1"></i> Not Verified
                                            </span>
                                        @endif
                                    </div>
                                    <div>
                                        <small class="text-muted d-block mb-1" style="color: #A1887F;">Phone Number</small>
                                        <p class="fw-semibold mb-0" style="color: #6D4C41;">+63 912 3456 789</p>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Account Information -->
                            <div class="col-md-6">
                                <div class="section-header mb-3">
                                    <h5 class="fw-bold" style="color: #6D4C41;">
                                        <i class="bi bi-shield-lock me-2" style="color: #C8925A;"></i>
                                        Account Information
                                    </h5>
                                    <div style="width: 50px; height: 2px; background: #C8925A;"></div>
                                </div>
                                
                                <div class="info-card" style="background: #FAFAFA; border-radius: 16px; padding: 15px;">
                                    <div class="mb-3">
                                        <small class="text-muted d-block mb-1" style="color: #A1887F;">User ID</small>
                                        <p class="fw-semibold mb-0" style="color: #6D4C41;">#{{ str_pad($user->id, 6, '0', STR_PAD_LEFT) }}</p>
                                    </div>
                                    <div class="mb-3">
                                        <small class="text-muted d-block mb-1" style="color: #A1887F;">Member Since</small>
                                        <p class="fw-semibold mb-0" style="color: #6D4C41;">{{ $user->created_at->format('F j, Y') }}</p>
                                    </div>
                                    <div>
                                        <small class="text-muted d-block mb-1" style="color: #A1887F;">Last Login</small>
                                        <p class="fw-semibold mb-0" style="color: #6D4C41;">{{ $user->updated_at->format('F j, Y h:i A') }}</p>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Address Information (Additional) -->
                            <div class="col-md-12">
                                <div class="section-header mb-3">
                                    <h5 class="fw-bold" style="color: #6D4C41;">
                                        <i class="bi bi-geo-alt me-2" style="color: #C8925A;"></i>
                                        Shipping Address
                                    </h5>
                                    <div style="width: 50px; height: 2px; background: #C8925A;"></div>
                                </div>
                                
                                <div class="info-card" style="background: #FAFAFA; border-radius: 16px; padding: 15px;">
                                    <div class="row">
                                        <div class="col-md-8">
                                            <p class="mb-2" style="color: #6D4C41;">
                                                <i class="bi bi-house-door-fill me-2" style="color: #C8925A;"></i>
                                                Block 1, Lot 2, Phase 3, Brgy. Poblacion
                                            </p>
                                            <p class="mb-2" style="color: #6D4C41;">
                                                <i class="bi bi-building me-2" style="color: #C8925A;"></i>
                                                Mansalay, Oriental Mindoro
                                            </p>
                                            <p class="mb-0" style="color: #6D4C41;">
                                                <i class="bi bi-envelope me-2" style="color: #C8925A;"></i>
                                                5203, Philippines
                                            </p>
                                        </div>
                                        <div class="col-md-4 text-md-end">
                                            <button class="btn btn-sm rounded-pill" style="background: #EFEBE9; color: #6D4C41;">
                                                <i class="bi bi-pencil me-1"></i> Update Address
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Account Security (Additional) -->
                            <div class="col-md-12">
                                <div class="section-header mb-3">
                                    <h5 class="fw-bold" style="color: #6D4C41;">
                                        <i class="bi bi-lock me-2" style="color: #C8925A;"></i>
                                        Account Security
                                    </h5>
                                    <div style="width: 50px; height: 2px; background: #C8925A;"></div>
                                </div>
                                
                                <div class="info-card" style="background: #FAFAFA; border-radius: 16px; padding: 15px;">
                                    <div class="row align-items-center">
                                        <div class="col-md-6">
                                            <p class="mb-1 fw-semibold" style="color: #6D4C41;">Password</p>
                                            <small style="color: #A1887F;">Last changed 3 months ago</small>
                                        </div>
                                        <div class="col-md-6 text-md-end">
                                            <button class="btn btn-sm rounded-pill" style="background: #B85042; color: white;">
                                                <i class="bi bi-key me-1"></i> Change Password
                                            </button>
                                        </div>
                                    </div>
                                    <hr style="border-color: #EFEBE9; margin: 15px 0;">
                                    <div class="row align-items-center">
                                        <div class="col-md-6">
                                            <p class="mb-1 fw-semibold" style="color: #6D4C41;">Two-Factor Authentication</p>
                                            <small style="color: #A1887F;">Add an extra layer of security</small>
                                        </div>
                                        <div class="col-md-6 text-md-end">
                                            <button class="btn btn-sm rounded-pill" style="background: #EFEBE9; color: #6D4C41;">
                                                <i class="bi bi-shield-plus me-1"></i> Enable 2FA
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Recent Activity (Additional) -->
                            <div class="col-md-12">
                                <div class="section-header mb-3">
                                    <h5 class="fw-bold" style="color: #6D4C41;">
                                        <i class="bi bi-activity me-2" style="color: #C8925A;"></i>
                                        Recent Activity
                                    </h5>
                                    <div style="width: 50px; height: 2px; background: #C8925A;"></div>
                                </div>
                                
                                <div class="info-card" style="background: #FAFAFA; border-radius: 16px; padding: 15px;">
                                    <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
                                        <div>
                                            <span class="badge rounded-pill me-2" style="background: #A5D6A7; color: #2E5E2E;">Order #ORD-001</span>
                                            <small style="color: #A1887F;">Delivered on April 10, 2026</small>
                                        </div>
                                        <a href="#" class="text-decoration-none small" style="color: #C8925A;">View Details →</a>
                                    </div>
                                    <hr style="border-color: #EFEBE9; margin: 12px 0;">
                                    <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
                                        <div>
                                            <span class="badge rounded-pill me-2" style="background: #FFE5B4; color: #C8925A;">Order #ORD-002</span>
                                            <small style="color: #A1887F;">Shipped on April 8, 2026</small>
                                        </div>
                                        <a href="#" class="text-decoration-none small" style="color: #C8925A;">Track Order →</a>
                                    </div>
                                    <hr style="border-color: #EFEBE9; margin: 12px 0;">
                                    <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
                                        <div>
                                            <span class="badge rounded-pill me-2" style="background: #EFEBE9; color: #6D4C41;">Wishlist</span>
                                            <small style="color: #A1887F;">Added Bamboo Craft Decor</small>
                                        </div>
                                        <a href="/wishlist" class="text-decoration-none small" style="color: #C8925A;">View Wishlist →</a>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="row g-3 mt-2">
                            <div class="col-md-4">
                                <a href="/dashboard" class="btn w-100 py-3 fw-semibold rounded-pill" 
                                   style="background: #EFEBE9; color: #6D4C41; transition: all 0.3s ease;"
                                   onmouseover="this.style.background='#D7CCC8'"
                                   onmouseout="this.style.background='#EFEBE9'">
                                    <i class="bi bi-arrow-left me-2"></i> Back to Dashboard
                                </a>
                            </div>
                            <div class="col-md-4">
                                <button type="button" class="btn w-100 py-3 fw-semibold rounded-pill" 
                                        style="background: #C8925A; color: white; transition: all 0.3s ease;"
                                        onmouseover="this.style.background='#b57f45'"
                                        onmouseout="this.style.background='#C8925A'">
                                    <i class="bi bi-pencil-square me-2"></i> Edit Profile
                                </button>
                            </div>
                            <div class="col-md-4">
                                <button type="button" class="btn w-100 py-3 fw-semibold rounded-pill" 
                                        style="background: #B85042; color: white; transition: all 0.3s ease;"
                                        onmouseover="this.style.background='#6D4C41'"
                                        onmouseout="this.style.background='#B85042'">
                                    <i class="bi bi-box-arrow-right me-2"></i> Logout
                                </button>
                            </div>
                        </div>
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
    /* Smooth transitions */
    .btn, .info-card {
        transition: all 0.3s ease;
    }
    
    .info-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(0,0,0,0.05);
    }
    
    /* Custom scrollbar */
    ::-webkit-scrollbar {
        width: 8px;
    }
    
    ::-webkit-scrollbar-track {
        background: #EFEBE9;
        border-radius: 10px;
    }
    
    ::-webkit-scrollbar-thumb {
        background: #C8925A;
        border-radius: 10px;
    }
    
    ::-webkit-scrollbar-thumb:hover {
        background: #6D4C41;
    }
    
    /* Responsive */
    @media (max-width: 768px) {
        .profile-page {
            padding: 20px 0;
        }
        
        .p-4.p-lg-5 {
            padding: 20px !important;
        }
    }
</style>
@endpush