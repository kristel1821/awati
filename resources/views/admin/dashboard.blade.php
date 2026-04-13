@extends('layouts.admin')

@section('content')

<div class="admin-dashboard" style="background: linear-gradient(135deg, #FAFAFA 0%, #EFEBE9 100%); min-height: 100vh; padding: 30px 0;">
    <div class="container-fluid px-4">
        
        
        <div class="row g-4">
            
            <!-- ========== MAIN CONTENT ========== -->
            <div>
                
                {{-- Stats Cards Row --}}
                <div class="row row-cols-1 row-cols-md-4 g-4 mb-4">
                    <div class="col">
                        <div class="card border-0 shadow-sm text-center p-3 h-100" style="border-radius: 20px; background: white; transition: all 0.3s ease;" onmouseover="this.style.transform='translateY(-5px)'" onmouseout="this.style.transform='translateY(0)'"><!-- Card 1 -->
                            <div class="mx-auto mb-2" style="width: 55px; height: 55px; background: #EFEBE9; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                <i class="bi bi-basket-fill fs-3" style="color: #C8925A;"></i>
                            </div>
                            <h6 style="color: #A1887F;">Total Products</h6>
                            <h3 style="color: #B85042; font-weight: 800;">120</h3>
                            <small style="color: #A5D6A7;">
                                <i class="bi bi-arrow-up me-1"></i> +8 new
                            </small>
                        </div>
                    </div>
                    <div class="col">
                        <div class="card border-0 shadow-sm text-center p-3 h-100" style="border-radius: 20px; background: white; transition: all 0.3s ease;" onmouseover="this.style.transform='translateY(-5px)'" onmouseout="this.style.transform='translateY(0)'"><!-- Card 2 -->
                            <div class="mx-auto mb-2" style="width: 55px; height: 55px; background: #EFEBE9; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                <i class="bi bi-people-fill fs-3" style="color: #C8925A;"></i>
                            </div>
                            <h6 style="color: #A1887F;">Revenue This Month</h6>
                            <h3 style="color: #B85042; font-weight: 800;">₱45,280</h3>
                            <small style="color: #A5D6A7;">
                                <i class="bi bi-arrow-up me-1"></i> +12.5% from last month
                            </small>
                        </div>
                    </div>
                    <div class="col">
                        <div class="card border-0 shadow-sm text-center p-3 h-100" style="border-radius: 20px; background: white; transition: all 0.3s ease;" onmouseover="this.style.transform='translateY(-5px)'" onmouseout="this.style.transform='translateY(0)'"><!-- Card 3 -->
                            <div class="mx-auto mb-2" style="width: 55px; height: 55px; background: #EFEBE9; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                <i class="bi bi-people-fill fs-3" style="color: #C8925A;"></i>
                            </div>
                            <h6 style="color: #A1887F;">Total Users</h6>
                            <h3 style="color: #B85042; font-weight: 800;">350</h3>
                            <small style="color: #A5D6A7;">
                                <i class="bi bi-arrow-up me-1"></i> +12 this week
                            </small>
                        </div>
                    </div>
                    <div class="col">
                        <div class="card border-0 shadow-sm text-center p-3 h-100" style="border-radius: 20px; background: white; transition: all 0.3s ease;" onmouseover="this.style.transform='translateY(-5px)'" onmouseout="this.style.transform='translateY(0)'"><!-- Card 4 -->
                            <div class="mx-auto mb-2" style="width: 55px; height: 55px; background: #EFEBE9; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                <i class="bi bi-cart-check-fill fs-3" style="color: #C8925A;"></i>
                            </div>
                            <h6 style="color: #A1887F;">Total Orders</h6>
                            <h3 style="color: #B85042; font-weight: 800;">75</h3>
                            <small style="color: #A5D6A7;">
                                <i class="bi bi-arrow-up me-1"></i> +5 pending
                            </small>
                        </div>
                    </div>
                </div>
                
                {{-- Quick Actions --}}
                <div class="row g-4 mt-2">
                    <div class="col-md-6">
                        <div class="card border-0 shadow-sm" style="border-radius: 20px; background: white;">
                            <div class="card-body p-4">
                                <div class="d-flex align-items-center gap-3">
                                    <div style="width: 50px; height: 50px; background: #EFEBE9; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                        <i class="bi bi-plus-lg fs-4" style="color: #C8925A;"></i>
                                    </div>
                                    <div class="flex-grow-1">
                                        <h6 style="color: #6D4C41; margin-bottom: 0;">Add New Product</h6>
                                        <small style="color: #A1887F;">Add a new Mangyan craft to your store</small>
                                    </div>
                                    <a href="#" class="btn rounded-pill btn-sm" style="background: #B85042; color: white;">Add</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card border-0 shadow-sm" style="border-radius: 20px; background: white;">
                            <div class="card-body p-4">
                                <div class="d-flex align-items-center gap-3">
                                    <div style="width: 50px; height: 50px; background: #EFEBE9; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                        <i class="bi bi-envelope-paper fs-4" style="color: #C8925A;"></i>
                                    </div>
                                    <div class="flex-grow-1">
                                        <h6 style="color: #6D4C41; margin-bottom: 0;">Manage Inquiries</h6>
                                        <small style="color: #A1887F;">Reply to customer messages</small>
                                    </div>
                                    <a href="#" class="btn rounded-pill btn-sm" style="background: #EFEBE9; color: #6D4C41;">View</a>
                                </div>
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
    /* Active menu styling */
    .active-menu {
        background: #EFEBE9;
        color: #B85042;
    }
    
    .menu-item {
        transition: all 0.3s ease;
    }
    
    /* Table hover effect */
    .table tbody tr:hover {
        background: #FAFAFA;
    }
    
    /* Smooth transitions */
    .card {
        transition: all 0.3s ease;
    }
    
    /* Responsive */
    @media (max-width: 768px) {
        .admin-dashboard {
            padding: 20px 0;
        }
        
        .container-fluid {
            padding-left: 16px !important;
            padding-right: 16px !important;
        }
    }
</style>
@endpush