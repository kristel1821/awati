@extends('layouts.user')

@section('content')

<div class="cart-page" style="background: #FAFAFA; min-height: 100vh; padding: 60px 0;">
    <div class="container">
        
        {{-- Cart Table --}}
         <div class="table-responsive">
                <table class="table mb-0" style="margin: 0;">
                    <thead style="background: #EFEBE9;">
                        <tr>
                            <th class="border-0 py-3 px-4" style="color: #6D4C41; font-weight: 600;">Product</th>
                            <th class="border-0 py-3" style="color: #6D4C41; font-weight: 600;">Price</th>
                            <th class="border-0 py-3" style="color: #6D4C41; font-weight: 600;">Qty</th>
                            <th class="border-0 py-3" style="color: #6D4C41; font-weight: 600;">Total</th>
                            
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="py-3 px-4">
                                <div class="d-flex align-items-center gap-3">
                                    <input type="checkbox" name="cart_item[]" value="1" style="transform: scale(1.5);">
                                    <div style="width: 60px; height: 60px; background: #EFEBE9; border-radius: 12px;"></div>

                                    <span style="color: #6D4C41; font-weight: 500;">Woven Basket</span>
                                </div>
                            </td>
                            <td class="py-3" style="color: #B85042; font-weight: 500;">₱200</td>
                            <td class="py-3">
                                <input type="number" value="1" min="1" 
                                       style="width: 60px; text-align: center; border: 1px solid #EFEBE9; border-radius: 8px; padding: 6px; color: #6D4C41;">
                            </td>
                            <td class="py-3" style="color: #B85042; font-weight: 700;">₱200</td>
                            <td class="py-3">
                                <button class="btn btn-danger btn-sm">Remove</button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        
        {{-- Total and Checkout --}}
        <div class="mt-4">
            <div class="d-flex justify-content-end">
                <div>
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between mb-3">
                            <span style="color: #A1887F;">Subtotal</span>
                            <span style="color: #6D4C41; font-weight: 600;">₱200</span>
                        </div>
                        <div class="d-flex justify-content-between mb-3">
                            <span style="color: #A1887F;">Shipping</span>
                            <span style="color: #6D4C41; font-weight: 600;">₱50</span>
                        </div>
                        <div class="d-flex justify-content-between pt-2 mb-4" style="border-top: 1px solid #EFEBE9;">
                            <span style="color: #6D4C41; font-weight: 700; font-size: 1.1rem;">Total</span>
                            <span style="color: #B85042; font-weight: 800; font-size: 1.3rem;">₱250</span>
                        </div>
                        <a href="/checkout" class="btn w-100 rounded-pill fw-bold py-2 text-center text-decoration-none"
                           style="background: #B85042; color: white; transition: all 0.3s ease;"
                           onmouseover="this.style.background='#6D4C41'"
                           onmouseout="this.style.background='#B85042'">
                            Proceed to Checkout
                        </a>
                    </div>
                </div>
            </div>
        </div>
</div>

@endsection

@push('styles')
<style>
    /* Input styling */
    input[type=number]::-webkit-inner-spin-button, 
    input[type=number]::-webkit-outer-spin-button {
        opacity: 0.5;
    }
    
    input[type=number]:focus {
        border-color: #C8925A !important;
        outline: none;
    }
    
    /* Table styling */
    .table td, .table th {
        vertical-align: middle;
    }
    
    /* Responsive */
    @media (max-width: 576px) {
        .cart-page {
            padding: 30px 0;
        }
        
        .table td, .table th {
            padding: 12px 8px;
        }
        
        .card-body {
            padding: 20px;
        }
    }
</style>
@endpush