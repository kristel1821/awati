@extends('layouts.user')

@section('content')

<div class="dashboard-container" style="background: linear-gradient(135deg, #FAFAFA 0%, #EFEBE9 100%); min-height: 100vh; padding: 40px 0;">
    <div class="container-fluid px-4">
        

        <div class="row g-4">


            <!-- ========== MAIN CONTENT ========== -->
            <div >

                <!-- STATS CARDS -->
                <div class="row g-4 mb-4">
                    <div class="col-md-4">
                        <div class="card border-0 shadow-sm text-center p-3 h-100" style="border-radius: 20px; background: white; transition: all 0.3s ease;" onmouseover="this.style.transform='translateY(-5px)'" onmouseout="this.style.transform='translateY(0)'">
                            <div class="mx-auto mb-2" style="width: 50px; height: 50px; background: #EFEBE9; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                <i class="bi bi-truck fs-4" style="color: #C8925A;"></i>
                            </div>
                            <h6 style="color: #A1887F;">Total Orders</h6>
                            <h3 style="color: #B85042; font-weight: 800;">5</h3>
                            <small style="color: #A1887F;">+2 from last month</small>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card border-0 shadow-sm text-center p-3 h-100" style="border-radius: 20px; background: white; transition: all 0.3s ease;" onmouseover="this.style.transform='translateY(-5px)'" onmouseout="this.style.transform='translateY(0)'">
                            <div class="mx-auto mb-2" style="width: 50px; height: 50px; background: #EFEBE9; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                <i class="bi bi-heart fs-4" style="color: #C8925A;"></i>
                            </div>
                            <h6 style="color: #A1887F;">Wishlist Items</h6>
                            <h3 style="color: #B85042; font-weight: 800;">3</h3>
                            <small style="color: #A1887F;">Saved for later</small>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card border-0 shadow-sm text-center p-3 h-100" style="border-radius: 20px; background: white; transition: all 0.3s ease;" onmouseover="this.style.transform='translateY(-5px)'" onmouseout="this.style.transform='translateY(0)'">
                            <div class="mx-auto mb-2" style="width: 50px; height: 50px; background: #EFEBE9; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                <i class="bi bi-cart fs-4" style="color: #C8925A;"></i>
                            </div>
                            <h6 style="color: #A1887F;">Cart Items</h6>
                            <h3 style="color: #B85042; font-weight: 800;">2</h3>
                            <small style="color: #A1887F;">Ready to checkout</small>
                        </div>
                    </div>
                </div>
                
                {{-- Recommended Products --}}
                <div class="mt-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 style="color: #6D4C41; font-weight: 600;">
                            <i class="bi bi-stars me-2" style="color: #C8925A;"></i>
                            Recommended for You
                        </h5>
                    </div>
                    <div class="row g-3">
                        <div class="col-md-4">
                            <div class="card border-0 shadow-sm h-100 text-center p-3" style="border-radius: 16px;">
                                <img src="https://via.placeholder.com/100x80/D7CCC8/6D4C41?text=Woven" class="mx-auto mb-2" style="width: 80px; height: 80px; object-fit: cover; border-radius: 12px;">
                                <h6 style="color: #6D4C41;">Woven Basket</h6>
                                <p class="price mb-2" style="color: #B85042; font-weight: 700;">₱200</p>
                                <button class="btn btn-sm rounded-pill" style="background: #EFEBE9; color: #6D4C41;">Add to Cart</button>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card border-0 shadow-sm h-100 text-center p-3" style="border-radius: 16px;">
                                <img src="https://via.placeholder.com/100x80/D7CCC8/6D4C41?text=Bamboo" class="mx-auto mb-2" style="width: 80px; height: 80px; object-fit: cover; border-radius: 12px;">
                                <h6 style="color: #6D4C41;">Bamboo Craft</h6>
                                <p class="price mb-2" style="color: #B85042; font-weight: 700;">₱350</p>
                                <button class="btn btn-sm rounded-pill" style="background: #EFEBE9; color: #6D4C41;">Add to Cart</button>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card border-0 shadow-sm h-100 text-center p-3" style="border-radius: 16px;">
                                <img src="https://via.placeholder.com/100x80/D7CCC8/6D4C41?text=Abaca" class="mx-auto mb-2" style="width: 80px; height: 80px; object-fit: cover; border-radius: 12px;">
                                <h6 style="color: #6D4C41;">Abaca Bag</h6>
                                <p class="price mb-2" style="color: #B85042; font-weight: 700;">₱550</p>
                                <button class="btn btn-sm rounded-pill" style="background: #EFEBE9; color: #6D4C41;">Add to Cart</button>
                            </div>
                        </div>
                    </div>
                </div>
                 {{-- Support Card --}}
                <div class="card border-0 shadow-sm mt-4 text-center p-4" style="border-radius: 20px; background: #EFEBE9;">
                    <i class="bi bi-headset fs-1" style="color: #C8925A;"></i>
                    <h6 class="mt-2" style="color: #6D4C41;">Need Help?</h6>
                    <p class="small" style="color: #A1887F;">Contact our support team</p>
                    <a href="#" class="btn rounded-pill btn-sm" style="background: #B85042; color: white;">Chat Now</a>
                </div>
                
        
    </div>
</div>

@endsection

@push('styles')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<style>
    /* Hover effects */
    .menu-item {
        transition: all 0.3s ease;
    }
    
    /* Active menu styling */
    .active-menu {
        background: #EFEBE9;
        color: #B85042;
    }
    
    /* Table hover effect */
    .table tbody tr:hover {
        background: #FAFAFA;
    }
    
    /* Responsive */
    @media (max-width: 768px) {
        .dashboard-container {
            padding: 20px 0;
        }
        
        .container-fluid {
            padding-left: 16px !important;
            padding-right: 16px !important;
        }
    }
</style>
@endpush