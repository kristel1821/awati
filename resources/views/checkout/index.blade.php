@extends('layouts.user')

@section('content')

<div class="checkout-page" style="background: #FAFAFA; min-height: 100vh; padding: 60px 0;">
    <div class="container">
        
        <div class="row">
            {{-- Billing Form --}}
            <div class="col-lg-7 mb-4">
                <div class="card border-0 shadow-sm" style="border-radius: 20px; overflow: hidden; background: white;">
                    <div class="card-header border-0 py-3 px-4" style="background: #EFEBE9;">
                        <h5 class="mb-0" style="color: #6D4C41; font-weight: 600;">
                            <i class="bi bi-person me-2" style="color: #C8925A;"></i>
                            Billing Details
                        </h5>
                    </div>
                    <div class="card-body p-4">
                        <form>
                            {{-- Full Name --}}
                            <div class="mb-4">
                                <label class="form-label fw-semibold mb-2" style="color: #6D4C41;">
                                    Full Name
                                </label>
                                <input type="text" 
                                       class="form-control form-control-lg rounded-pill" 
                                       style="border: 2px solid #EFEBE9; background: white; padding: 12px 20px; transition: all 0.3s ease;"
                                       placeholder="Enter your full name">
                            </div>
                            
                            {{-- Email --}}
                            <div class="mb-4">
                                <label class="form-label fw-semibold mb-2" style="color: #6D4C41;">
                                    Email Address
                                </label>
                                <input type="email" 
                                       class="form-control form-control-lg rounded-pill" 
                                       style="border: 2px solid #EFEBE9; background: white; padding: 12px 20px; transition: all 0.3s ease;"
                                       placeholder="your@email.com">
                            </div>
                            
                            {{-- Address --}}
                            <div class="mb-4">
                                <label class="form-label fw-semibold mb-2" style="color: #6D4C41;">
                                    Delivery Address
                                </label>
                                <textarea rows="3" 
                                          class="form-control" 
                                          style="border: 2px solid #EFEBE9; background: white; padding: 12px 20px; border-radius: 16px; transition: all 0.3s ease; resize: vertical;"
                                          placeholder="House number, street, barangay, city, province"></textarea>
                            </div>
                            
                            {{-- Contact Number --}}
                            <div class="mb-4">
                                <label class="form-label fw-semibold mb-2" style="color: #6D4C41;">
                                    Contact Number
                                </label>
                                <input type="tel" 
                                       class="form-control form-control-lg rounded-pill" 
                                       style="border: 2px solid #EFEBE9; background: white; padding: 12px 20px; transition: all 0.3s ease;"
                                       placeholder="09xx xxx xxxx">
                            </div>
                            
                            {{-- Order Notes --}}
                            <div class="mb-4">
                                <label class="form-label fw-semibold mb-2" style="color: #6D4C41;">
                                    Order Notes (Optional)
                                </label>
                                <textarea rows="2" 
                                          class="form-control" 
                                          style="border: 2px solid #EFEBE9; background: white; padding: 12px 20px; border-radius: 16px; transition: all 0.3s ease; resize: vertical;"
                                          placeholder="Special instructions for delivery"></textarea>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            
            {{-- Order Summary --}}
            <div class="col-lg-5">
                <div class="card border-0 shadow-sm" style="border-radius: 20px; overflow: hidden; background: white; position: sticky; top: 20px;">
                    <div class="card-header border-0 py-3 px-4" style="background: #EFEBE9;">
                        <h5 class="mb-0" style="color: #6D4C41; font-weight: 600;">
                            <i class="bi bi-bag me-2" style="color: #C8925A;"></i>
                            Your Order
                        </h5>
                    </div>
                    <div class="card-body p-4">
                        {{-- Order Items --}}
                        <div style="max-height: 300px; overflow-y: auto;">
                            <div class="d-flex justify-content-between mb-3 pb-2" style="border-bottom: 1px solid #EFEBE9;">
                                <div>
                                    <span style="color: #6D4C41; font-weight: 500;">Woven Basket</span>
                                    <small class="d-block" style="color: #C8925A;">Qty: 1</small>
                                </div>
                                <span style="color: #B85042; font-weight: 600;">₱200</span>
                            </div>
                            <div class="d-flex justify-content-between mb-3 pb-2" style="border-bottom: 1px solid #EFEBE9;">
                                <div>
                                    <span style="color: #6D4C41; font-weight: 500;">Bamboo Craft</span>
                                    <small class="d-block" style="color: #C8925A;">Qty: 2</small>
                                </div>
                                <span style="color: #B85042; font-weight: 600;">₱700</span>
                            </div>
                            <div class="d-flex justify-content-between mb-3 pb-2" style="border-bottom: 1px solid #EFEBE9;">
                                <div>
                                    <span style="color: #6D4C41; font-weight: 500;">Abaca Bag</span>
                                    <small class="d-block" style="color: #C8925A;">Qty: 1</small>
                                </div>
                                <span style="color: #B85042; font-weight: 600;">₱550</span>
                            </div>
                        </div>
                        
                        {{-- Totals --}}
                        <div class="mt-3 pt-3">
                            <div class="d-flex justify-content-between mb-2">
                                <span style="color: #A1887F;">Subtotal</span>
                                <span style="color: #6D4C41;">₱1,450</span>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span style="color: #A1887F;">Shipping</span>
                                <span style="color: #6D4C41;">₱100</span>
                            </div>
                            <div class="d-flex justify-content-between mb-4">
                                <span style="color: #6D4C41; font-weight: 700; font-size: 1.2rem;">Total</span>
                                <span style="color: #B85042; font-weight: 800; font-size: 1.5rem;">₱1,724</span>
                            </div>
                        </div>
                        
                        {{-- Payment Method --}}
                        <div class="mb-4">
                            <label class="form-label fw-semibold mb-2" style="color: #6D4C41;">
                                Payment Method
                            </label>
                            <div class="border rounded-3 p-3" style="border-color: #EFEBE9 !important;">
                                <div class="form-check mb-2">
                                    <input class="form-check-input" type="radio" name="payment" id="cod" checked style="border-color: #C8925A;">
                                    <label class="form-check-label" for="cod" style="color: #6D4C41;">
                                        Cash on Delivery (COD)
                                    </label>
                                </div>
                                <div class="form-check mb-2">
                                    <input class="form-check-input" type="radio" name="payment" id="gcash" style="border-color: #C8925A;">
                                    <label class="form-check-label" for="gcash" style="color: #6D4C41;">
                                        GCash / Maya
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="payment" id="bank" style="border-color: #C8925A;">
                                    <label class="form-check-label" for="bank" style="color: #6D4C41;">
                                        Bank Transfer
                                    </label>
                                </div>
                            </div>
                        </div>
                        
                        {{-- Place Order Button --}}
                        <button class="btn w-100 rounded-pill fw-bold py-3"
                                style="background: #B85042; color: white; border: none; transition: all 0.3s ease; font-size: 1rem;"
                                onmouseover="this.style.background='#6D4C41'; this.style.transform='translateY(-2px)'"
                                onmouseout="this.style.background='#B85042'; this.style.transform='translateY(0)'">
                            <i class="bi bi-shield-check me-2"></i>
                            Place Order
                        </button>
                        
                        {{-- Secure Note --}}
                        <p class="text-center small mt-3 mb-0" style="color: #A1887F;">
                            <i class="bi bi-lock-fill me-1"></i> Secure payment protected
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
    .form-control:focus, textarea:focus {
        border-color: #C8925A !important;
        box-shadow: 0 0 0 3px rgba(200, 146, 90, 0.15) !important;
        outline: none;
    }
    
    /* Radio button styling */
    .form-check-input:checked {
        background-color: #B85042;
        border-color: #B85042;
    }
    
    .form-check-input:focus {
        border-color: #C8925A;
        box-shadow: 0 0 0 2px rgba(200, 146, 90, 0.25);
    }
    
    /* Smooth transitions */
    .btn, .form-control, textarea {
        transition: all 0.3s ease;
    }
    
    /* Custom scrollbar for order items */
    ::-webkit-scrollbar {
        width: 5px;
    }
    
    ::-webkit-scrollbar-track {
        background: #EFEBE9;
        border-radius: 10px;
    }
    
    ::-webkit-scrollbar-thumb {
        background: #C8925A;
        border-radius: 10px;
    }
    
    /* Responsive */
    @media (max-width: 768px) {
        .checkout-page {
            padding: 30px 0;
        }
        
        .card-body {
            padding: 20px !important;
        }
    }
</style>
@endpush