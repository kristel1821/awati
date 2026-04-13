@extends('layouts.app')

@section('content')

<div class="product-detail" style="background: #FAFAFA; min-height: 100vh; padding: 40px 0;">
    <div class="container">
        
        {{-- Breadcrumb --}}
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb" style="background: transparent;">
                <li class="breadcrumb-item"><a href="/" style="color: #C8925A; text-decoration: none;">Home</a></li>
                <li class="breadcrumb-item"><a href="/products" style="color: #C8925A; text-decoration: none;">Products</a></li>
                <li class="breadcrumb-item active" style="color: #A1887F;" aria-current="page">Handmade Mangyan Product</li>
            </ol>
        </nav>
        
        <div class="row g-5">
            {{-- Product Image Section --}}
            <div class="col-md-6">
                <div class="position-relative">
                    {{-- Main Image --}}
                    <div class="card border-0 shadow-lg" style="border-radius: 24px; overflow: hidden; background: white;">
                        <img src="https://via.placeholder.com/600x500/D7CCC8/6D4C41?text=Mangyan+Craft" 
                             class="img-fluid w-100" 
                             style="height: auto; object-fit: cover;"
                             alt="Handmade Mangyan Product">
                    </div>
                    
                    {{-- Badge --}}
                    <div class="position-absolute top-0 start-0 m-3">
                        <span class="badge px-3 py-2 rounded-pill" 
                              style="background: #B85042; color: white; font-weight: 500;">
                            <i class="bi bi-star-fill me-1" style="font-size: 10px;"></i> Handcrafted
                        </span>
                    </div>
                    
                    {{-- Thumbnail Gallery --}}
                    <div class="row g-2 mt-3">
                        <div class="col-3">
                            <div class="card border-0 shadow-sm" style="border-radius: 12px; overflow: hidden; cursor: pointer;">
                                <img src="https://via.placeholder.com/100x100/D7CCC8/6D4C41?text=View+1" class="img-fluid">
                            </div>
                        </div>
                        <div class="col-3">
                            <div class="card border-0 shadow-sm" style="border-radius: 12px; overflow: hidden; cursor: pointer;">
                                <img src="https://via.placeholder.com/100x100/EFEBE9/6D4C41?text=View+2" class="img-fluid">
                            </div>
                        </div>
                        <div class="col-3">
                            <div class="card border-0 shadow-sm" style="border-radius: 12px; overflow: hidden; cursor: pointer;">
                                <img src="https://via.placeholder.com/100x100/D7CCC8/6D4C41?text=View+3" class="img-fluid">
                            </div>
                        </div>
                        <div class="col-3">
                            <div class="card border-0 shadow-sm" style="border-radius: 12px; overflow: hidden; cursor: pointer;">
                                <img src="https://via.placeholder.com/100x100/EFEBE9/6D4C41?text=View+4" class="img-fluid">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            {{-- Product Info Section --}}
            <div class="col-md-6">
                {{-- Category --}}
                <div class="mb-2">
                    <span class="badge px-3 py-1 rounded-pill" style="background: #EFEBE9; color: #C8925A; font-weight: 500;">
                        <i class="bi bi-tag-fill me-1"></i> Mangyan Heritage
                    </span>
                </div>
                
                {{-- Title --}}
                <h2 style="color: #6D4C41; font-weight: 700; font-size: 2rem;">Handmade Mangyan Product</h2>
                
                {{-- Rating --}}
                <div class="d-flex align-items-center gap-2 mb-3">
                    <div class="text-warning">
                        <i class="bi bi-star-fill" style="color: #C8925A;"></i>
                        <i class="bi bi-star-fill" style="color: #C8925A;"></i>
                        <i class="bi bi-star-fill" style="color: #C8925A;"></i>
                        <i class="bi bi-star-fill" style="color: #C8925A;"></i>
                        <i class="bi bi-star-half" style="color: #C8925A;"></i>
                    </div>
                    <span style="color: #A1887F;">(24 customer reviews)</span>
                </div>
                
                {{-- Price --}}
                <h3 class="price mb-3" style="color: #B85042; font-weight: 800; font-size: 2rem;">₱250</h3>
                
                {{-- Description --}}
                <div class="mb-4">
                    <p style="color: #6D4C41; line-height: 1.7;">
                        This product is handcrafted by Mangyan artisans using natural materials.
                        It reflects cultural heritage and sustainable craftsmanship from 
                        <strong style="color: #B85042;">Mansalay, Oriental Mindoro</strong>.
                    </p>
                </div>
                
                {{-- Product Details --}}
                <div class="mb-4 p-3 rounded-3" style="background: #EFEBE9;">
                    <div class="row g-2">
                        <div class="col-6">
                            <small style="color: #A1887F;">Material</small>
                            <p class="mb-0 fw-semibold" style="color: #6D4C41;">Natural Abaca / Bamboo</p>
                        </div>
                        <div class="col-6">
                            <small style="color: #A1887F;">Origin</small>
                            <p class="mb-0 fw-semibold" style="color: #6D4C41;">Mansalay, Oriental Mindoro</p>
                        </div>
                        <div class="col-6">
                            <small style="color: #A1887F;">Dimensions</small>
                            <p class="mb-0 fw-semibold" style="color: #6D4C41;">30 x 20 x 15 cm</p>
                        </div>
                        <div class="col-6">
                            <small style="color: #A1887F;">Weight</small>
                            <p class="mb-0 fw-semibold" style="color: #6D4C41;">0.5 kg</p>
                        </div>
                    </div>
                </div>
                
                {{-- Quantity Selector --}}
                <div class="mb-4">
                    <label class="form-label fw-semibold mb-2" style="color: #6D4C41;">Quantity</label>
                    <div class="d-flex align-items-center gap-3">
                        <div class="d-flex align-items-center border rounded-pill" style="border-color: #EFEBE9 !important;">
                            <button class="btn rounded-pill" style="background: transparent; color: #6D4C41; padding: 8px 16px;"
                                    onmouseover="this.style.background='#EFEBE9'"
                                    onmouseout="this.style.background='transparent'">
                                <i class="bi bi-dash-lg"></i>
                            </button>
                            <input type="number" value="1" min="1" 
                                   style="width: 60px; text-align: center; border: none; outline: none; color: #6D4C41; font-weight: 600;">
                            <button class="btn rounded-pill" style="background: transparent; color: #6D4C41; padding: 8px 16px;"
                                    onmouseover="this.style.background='#EFEBE9'"
                                    onmouseout="this.style.background='transparent'">
                                <i class="bi bi-plus-lg"></i>
                            </button>
                        </div>
                        <span style="color: #A1887F;">In Stock</span>
                    </div>
                </div>
                
                {{-- Action Buttons --}}
                <div class="d-flex gap-3 mb-4">
                    <button class="btn flex-grow-1 rounded-pill fw-bold py-3"
                            style="background: #B85042; color: white; transition: all 0.3s ease; font-size: 1rem;"
                            onmouseover="this.style.background='#6D4C41'; this.style.transform='translateY(-2px)'"
                            onmouseout="this.style.background='#B85042'; this.style.transform='translateY(0)'">
                        <i class="bi bi-cart-plus-fill me-2"></i> Add to Cart
                    </button>
                    <a href="/cart" class="btn flex-grow-1 rounded-pill fw-bold py-3 text-decoration-none text-center"
                       style="background: transparent; color: #6D4C41; border: 2px solid #C8925A; transition: all 0.3s ease;"
                       onmouseover="this.style.background='#EFEBE9'"
                       onmouseout="this.style.background='transparent'">
                        <i class="bi bi-cart-check me-2"></i> Go to Cart
                    </a>
                </div>
                
                {{-- Share & Save --}}
                <div class="d-flex gap-3">
                    <a href="#" class="text-decoration-none small" style="color: #C8925A;">
                        <i class="bi bi-heart me-1"></i> Add to Wishlist
                    </a>
                    <a href="#" class="text-decoration-none small" style="color: #C8925A;">
                        <i class="bi bi-share me-1"></i> Share
                    </a>
                </div>
            </div>
        </div>
        
        {{-- Product Tabs Section --}}
        <div class="row mt-5">
            <div class="col-12">
                <div class="card border-0 shadow-sm" style="border-radius: 20px; overflow: hidden;">
                    <ul class="nav nav-tabs border-0 px-4 pt-3" style="background: #EFEBE9; gap: 20px;" id="productTab" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active fw-semibold" id="description-tab" data-bs-toggle="tab" data-bs-target="#description" type="button" role="tab"
                                    style="color: #6D4C41; background: transparent; border: none; padding: 12px 0;">
                                Description
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link fw-semibold" id="details-tab" data-bs-toggle="tab" data-bs-target="#details" type="button" role="tab"
                                    style="color: #A1887F; background: transparent; border: none; padding: 12px 0;">
                                Product Details
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link fw-semibold" id="reviews-tab" data-bs-toggle="tab" data-bs-target="#reviews" type="button" role="tab"
                                    style="color: #A1887F; background: transparent; border: none; padding: 12px 0;">
                                Reviews (24)
                            </button>
                        </li>
                    </ul>
                    <div class="tab-content p-4" style="background: white;">
                        <div class="tab-pane fade show active" id="description" role="tabpanel">
                            <p style="color: #6D4C41; line-height: 1.7;">
                                This beautifully handcrafted product is made by skilled Mangyan artisans from Mansalay, Oriental Mindoro. 
                                Using traditional weaving techniques passed down through generations, each piece is unique and carries 
                                the rich cultural heritage of the Mangyan people.
                            </p>
                            <p style="color: #6D4C41; line-height: 1.7;">
                                The natural materials used are sustainably sourced from local forests, ensuring eco-friendly production 
                                that supports both the environment and the local community. Perfect as a decorative piece or a meaningful gift.
                            </p>
                        </div>
                        <div class="tab-pane fade" id="details" role="tabpanel">
                            <ul class="list-unstyled" style="color: #6D4C41;">
                                <li class="mb-2"><strong>Material:</strong> Natural Abaca fibers, Bamboo, Rattan</li>
                                <li class="mb-2"><strong>Color:</strong> Natural earth tones</li>
                                <li class="mb-2"><strong>Handcrafted in:</strong> Mansalay, Oriental Mindoro</li>
                                <li class="mb-2"><strong>Care Instructions:</strong> Wipe with dry cloth, keep away from moisture</li>
                                <li><strong>Authenticity:</strong> Certified authentic Mangyan handicraft</li>
                            </ul>
                        </div>
                        <div class="tab-pane fade" id="reviews" role="tabpanel">
                            <div class="text-center py-3">
                                <i class="bi bi-chat-quote fs-1" style="color: #C8925A;"></i>
                                <p style="color: #A1887F;" class="mt-2">Customer reviews coming soon!</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        {{-- Related Products Section --}}
        <div class="mt-5">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h4 style="color: #6D4C41; font-weight: 700;">You May Also Like</h4>
                <a href="/products" class="text-decoration-none" style="color: #C8925A;">View All →</a>
            </div>
            <div class="row g-4">
                @for($i = 1; $i <= 4; $i++)
                <div class="col-md-6 col-lg-3">
                    <div class="card h-100 border-0 shadow-sm hover-card" style="border-radius: 16px; overflow: hidden;">
                        <img src="https://via.placeholder.com/300x200/D7CCC8/6D4C41?text=Product+{{ $i }}" 
                             class="card-img-top" style="height: 200px; object-fit: cover;">
                        <div class="card-body text-center">
                            <h6 class="card-title" style="color: #6D4C41;">Mangyan Product {{ $i }}</h6>
                            <p class="price mb-2" style="color: #B85042; font-weight: 700;">₱{{ rand(150, 350) }}</p>
                            <button class="btn btn-sm rounded-pill px-3" style="background: #EFEBE9; color: #6D4C41;">
                                Quick View
                            </button>
                        </div>
                    </div>
                </div>
                @endfor
            </div>
        </div>
        
        {{-- Footer Pattern --}}
        <div class="text-center mt-5 pt-3">
            <div class="d-flex justify-content-center gap-2">
                <span style="width: 25px; height: 2px; background: #C8925A;"></span>
                <span style="width: 10px; height: 2px; background: #C8925A;"></span>
                <span style="width: 25px; height: 2px; background: #C8925A;"></span>
            </div>
            <p class="small mt-2" style="color: #A1887F;">
                <i class="bi bi-tree me-1"></i> Authentic Mangyan craftsmanship from Mansalay, Oriental Mindoro
            </p>
        </div>
        
    </div>
</div>

@endsection

@push('styles')
<style>
    /* Hover effect for related products */
    .hover-card {
        transition: all 0.3s ease;
    }
    
    .hover-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1) !important;
    }
    
    /* Active tab styling */
    .nav-link.active {
        color: #B85042 !important;
        border-bottom: 3px solid #B85042 !important;
    }
    
    /* Remove number input arrows */
    input[type=number]::-webkit-inner-spin-button, 
    input[type=number]::-webkit-outer-spin-button {
        opacity: 0.5;
    }
    
    /* Breadcrumb styling */
    .breadcrumb-item + .breadcrumb-item::before {
        color: #C8925A;
    }
    
    /* Responsive */
    @media (max-width: 768px) {
        .product-detail {
            padding: 20px 0;
        }
        
        .tab-content {
            padding: 1.5rem !important;
        }
    }
</style>
@endpush