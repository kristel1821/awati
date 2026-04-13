@extends('layouts.user')

@section('content')

<div class="wishlist-page" style="background: linear-gradient(135deg, #FAFAFA 0%, #EFEBE9 100%); min-height: 100vh; padding: 40px 0;">
    <div class="container">
        
        
        {{-- Wishlist Items Container --}}
        <div class="wishlist-items-container">
            
            {{-- Wishlist Item 1 --}}
            <div class="wishlist-item" style="background: white; border-radius: 20px; margin-bottom: 20px; border: 1px solid #EFEBE9; padding: 20px; transition: all 0.3s ease; box-shadow: 0 2px 8px rgba(0,0,0,0.05);" onmouseover="this.style.boxShadow='0 8px 25px rgba(0,0,0,0.1)'; this.style.borderColor='#C8925A'" onmouseout="this.style.boxShadow='0 2px 8px rgba(0,0,0,0.05)'; this.style.borderColor='#EFEBE9'">
                <div class="d-flex align-items-center flex-wrap gap-4">
                    {{-- Product Image --}}
                    <div class="wishlist-item-image" style="flex-shrink: 0;">
                        <img src="https://via.placeholder.com/120x120/D7CCC8/6D4C41?text=Product" alt="Product Name" 
                             style="width: 120px; height: 120px; object-fit: cover; border-radius: 16px;">
                    </div>
                    
                    {{-- Product Details --}}
                    <div class="wishlist-item-details flex-grow-1">
                        <h3 style="color: #6D4C41; font-weight: 700; font-size: 1.2rem; margin-bottom: 8px;">Handwoven Mangyan Basket</h3>
                        <p style="color: #A1887F; margin-bottom: 8px; font-size: 0.9rem;">Authentic handwoven basket made by Mangyan artisans from Mansalay, Oriental Mindoro.</p>
                        <div class="d-flex flex-wrap gap-3 align-items-center">
                            <p class="mb-0"><strong style="color: #6D4C41;">Price:</strong> <span style="color: #B85042; font-weight: 700;">₱453</span></p>
                            <p class="mb-0"><strong style="color: #6D4C41;">Status:</strong> <span class="badge rounded-pill px-3 py-1" style="background: #A5D6A7; color: #2E5E2E;">In Stock</span></p>
                        </div>
                    </div>
                    
                    {{-- Action Buttons --}}
                    <div class="wishlist-item-actions d-flex gap-2 flex-shrink-0">
                        <button class="btn rounded-pill px-4 py-2 fw-semibold" 
                                style="background: #B85042; color: white; transition: all 0.3s ease;"
                                onmouseover="this.style.background='#6D4C41'; this.style.transform='translateY(-2px)'"
                                onmouseout="this.style.background='#B85042'; this.style.transform='translateY(0)'">
                            <i class="bi bi-cart-plus me-1"></i> Add to Cart
                        </button>
                        <button class="btn rounded-pill px-4 py-2 fw-semibold" 
                                style="background: #ffe5e5; color: #B85042; transition: all 0.3s ease;"
                                onmouseover="this.style.background='#B85042'; this.style.color='white'"
                                onmouseout="this.style.background='#ffe5e5'; this.style.color='#B85042'">
                            <i class="bi bi-trash3 me-1"></i> Remove
                        </button>
                    </div>
                </div>
            </div>
            
            {{-- Wishlist Item 2 --}}
            <div class="wishlist-item" style="background: white; border-radius: 20px; margin-bottom: 20px; border: 1px solid #EFEBE9; padding: 20px; transition: all 0.3s ease; box-shadow: 0 2px 8px rgba(0,0,0,0.05);" onmouseover="this.style.boxShadow='0 8px 25px rgba(0,0,0,0.1)'; this.style.borderColor='#C8925A'" onmouseout="this.style.boxShadow='0 2px 8px rgba(0,0,0,0.05)'; this.style.borderColor='#EFEBE9'">
                <div class="d-flex align-items-center flex-wrap gap-4">
                    {{-- Product Image --}}
                    <div class="wishlist-item-image" style="flex-shrink: 0;">
                        <img src="https://via.placeholder.com/120x120/EFEBE9/6D4C41?text=Product" alt="Product Name" 
                             style="width: 120px; height: 120px; object-fit: cover; border-radius: 16px;">
                    </div>
                    
                    {{-- Product Details --}}
                    <div class="wishlist-item-details flex-grow-1">
                        <h3 style="color: #6D4C41; font-weight: 700; font-size: 1.2rem; margin-bottom: 8px;">Bamboo Craft Decor</h3>
                        <p style="color: #A1887F; margin-bottom: 8px; font-size: 0.9rem;">Elegant bamboo decor piece, perfect for home accent.</p>
                        <div class="d-flex flex-wrap gap-3 align-items-center">
                            <p class="mb-0"><strong style="color: #6D4C41;">Price:</strong> <span style="color: #B85042; font-weight: 700;">₱350</span></p>
                            <p class="mb-0"><strong style="color: #6D4C41;">Status:</strong> <span class="badge rounded-pill px-3 py-1" style="background: #FFE5B4; color: #C8925A;">Low Stock</span></p>
                        </div>
                    </div>
                    
                    {{-- Action Buttons --}}
                    <div class="wishlist-item-actions d-flex gap-2 flex-shrink-0">
                        <button class="btn rounded-pill px-4 py-2 fw-semibold" 
                                style="background: #B85042; color: white; transition: all 0.3s ease;"
                                onmouseover="this.style.background='#6D4C41'; this.style.transform='translateY(-2px)'"
                                onmouseout="this.style.background='#B85042'; this.style.transform='translateY(0)'">
                            <i class="bi bi-cart-plus me-1"></i> Add to Cart
                        </button>
                        <button class="btn rounded-pill px-4 py-2 fw-semibold" 
                                style="background: #ffe5e5; color: #B85042; transition: all 0.3s ease;"
                                onmouseover="this.style.background='#B85042'; this.style.color='white'"
                                onmouseout="this.style.background='#ffe5e5'; this.style.color='#B85042'">
                            <i class="bi bi-trash3 me-1"></i> Remove
                        </button>
                    </div>
                </div>
            </div>
            
            {{-- Wishlist Item 3 --}}
            <div class="wishlist-item" style="background: white; border-radius: 20px; margin-bottom: 20px; border: 1px solid #EFEBE9; padding: 20px; transition: all 0.3s ease; box-shadow: 0 2px 8px rgba(0,0,0,0.05);" onmouseover="this.style.boxShadow='0 8px 25px rgba(0,0,0,0.1)'; this.style.borderColor='#C8925A'" onmouseout="this.style.boxShadow='0 2px 8px rgba(0,0,0,0.05)'; this.style.borderColor='#EFEBE9'">
                <div class="d-flex align-items-center flex-wrap gap-4">
                    {{-- Product Image --}}
                    <div class="wishlist-item-image" style="flex-shrink: 0;">
                        <img src="https://via.placeholder.com/120x120/D7CCC8/6D4C41?text=Product" alt="Product Name" 
                             style="width: 120px; height: 120px; object-fit: cover; border-radius: 16px;">
                    </div>
                    
                    {{-- Product Details --}}
                    <div class="wishlist-item-details flex-grow-1">
                        <h3 style="color: #6D4C41; font-weight: 700; font-size: 1.2rem; margin-bottom: 8px;">Abaca Eco Bag</h3>
                        <p style="color: #A1887F; margin-bottom: 8px; font-size: 0.9rem;">Sustainable and eco-friendly bag made from natural abaca fibers.</p>
                        <div class="d-flex flex-wrap gap-3 align-items-center">
                            <p class="mb-0"><strong style="color: #6D4C41;">Price:</strong> <span style="color: #B85042; font-weight: 700;">₱550</span></p>
                            <p class="mb-0"><strong style="color: #6D4C41;">Status:</strong> <span class="badge rounded-pill px-3 py-1" style="background: #A5D6A7; color: #2E5E2E;">In Stock</span></p>
                        </div>
                    </div>
                    
                    {{-- Action Buttons --}}
                    <div class="wishlist-item-actions d-flex gap-2 flex-shrink-0">
                        <button class="btn rounded-pill px-4 py-2 fw-semibold" 
                                style="background: #B85042; color: white; transition: all 0.3s ease;"
                                onmouseover="this.style.background='#6D4C41'; this.style.transform='translateY(-2px)'"
                                onmouseout="this.style.background='#B85042'; this.style.transform='translateY(0)'">
                            <i class="bi bi-cart-plus me-1"></i> Add to Cart
                        </button>
                        <button class="btn rounded-pill px-4 py-2 fw-semibold" 
                                style="background: #ffe5e5; color: #B85042; transition: all 0.3s ease;"
                                onmouseover="this.style.background='#B85042'; this.style.color='white'"
                                onmouseout="this.style.background='#ffe5e5'; this.style.color='#B85042'">
                            <i class="bi bi-trash3 me-1"></i> Remove
                        </button>
                    </div>
                </div>
            </div>
            
        </div>
        
        {{-- Empty Wishlist State (Optional - shown when no items) --}}
        {{-- 
        <div class="empty-wishlist text-center py-5" style="background: white; border-radius: 24px; padding: 60px 20px;">
            <i class="bi bi-heart fs-1" style="color: #C8925A;"></i>
            <h3 style="color: #6D4C41; margin-top: 20px;">Your wishlist is empty</h3>
            <p style="color: #A1887F;">Save your favorite Mangyan crafts here</p>
            <a href="/products" class="btn rounded-pill px-4 py-2 mt-3" style="background: #B85042; color: white;">Start Shopping</a>
        </div>
        --}}
        
    </div>
</div>

@endsection

@push('styles')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<style>
    /* Smooth transitions */
    .wishlist-item {
        transition: all 0.3s ease;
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
        .wishlist-page {
            padding: 20px 0;
        }
        
        .wishlist-item .d-flex {
            flex-direction: column;
            text-align: center;
        }
        
        .wishlist-item-image {
            margin: 0 auto;
        }
        
        .wishlist-item-actions {
            justify-content: center;
            width: 100%;
        }
        
        .wishlist-item-actions button {
            flex: 1;
        }
    }
</style>
@endpush