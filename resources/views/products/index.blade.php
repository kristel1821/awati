@extends('layouts.app')

@section('content')

{{-- Hero Section - Full Screen Card Design --}}
<div class="hero-fullscreen d-flex align-items-center justify-content-center text-center" 
     style="min-height: 100vh; background: linear-gradient(135deg, #FAFAFA 0%, #EFEBE9 100%);">
    <div class="container px-4">
        {{-- Main Card --}}
        <div class="card border-0 shadow-lg mx-auto" 
             style="max-width: 900px; background: #FAFAFA; border-radius: 30px; overflow: hidden;">
            
            {{-- Card Header with Cultural Pattern --}}
            <div class="card-header border-0 py-4" 
                 style="background: linear-gradient(135deg, #6D4C41 0%, #4a3227 100%);">
                <div class="d-flex justify-content-center gap-3 mb-2">
                    <span style="width: 40px; height: 2px; background: #C8925A;"></span>
                    <span style="width: 20px; height: 2px; background: #C8925A;"></span>
                    <span style="width: 40px; height: 2px; background: #C8925A;"></span>
                </div>
                <p class="text-uppercase small tracking-wide mb-2" 
                   style="color: #D7CCC8; letter-spacing: 3px;">Mansalay · Oriental Mindoro</p>
            </div>
            
            {{-- Card Body --}}
            <div class="card-body p-5">
                {{-- Pakudos Inspired Decorative Element --}}
                <div class="mb-4">
                    <svg width="60" height="60" viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg" class="mx-auto">
                        <rect x="45" y="10" width="10" height="80" fill="#B85042"/>
                        <rect x="10" y="45" width="80" height="10" fill="#B85042"/>
                        <circle cx="50" cy="50" r="8" fill="#6D4C41"/>
                        <rect x="25" y="25" width="10" height="10" fill="#C8925A"/>
                        <rect x="65" y="25" width="10" height="10" fill="#C8925A"/>
                        <rect x="25" y="65" width="10" height="10" fill="#C8925A"/>
                        <rect x="65" y="65" width="10" height="10" fill="#C8925A"/>
                    </svg>
                </div>
                
                <h1 class="display-3 fw-bold mb-4" 
                    style="color: #6D4C41; font-family: 'Georgia', serif;">
                    Discover Authentic<br>
                    Mangyan Crafts
                </h1>
                
                <p class="lead mb-4" style="color: #A1887F; max-width: 600px; margin: 0 auto;">
                    Handwoven treasures from <strong class="fw-bold" style="color: #B85042;">Mansalay, Oriental Mindoro</strong>. 
                    Each piece tells a story of heritage, artistry, and tradition passed down through generations of Mangyan artisans.
                </p>
                
                {{-- Location Badge --}}
                <div class="mb-4">
                    <span class="badge px-4 py-2 rounded-pill" 
                          style="background: #EFEBE9; color: #6D4C41; border-left: 3px solid #B85042;">
                        <i class="bi bi-geo-alt-fill me-1" style="color: #B85042;"></i> 
                        Proudly from Mansalay, Oriental Mindoro
                    </span>
                </div>
                
                {{-- Stats Row --}}
                <div class="row justify-content-center g-4 mb-5">
                    <div class="col-4">
                        <h3 class="fw-bold mb-0" style="color: #B85042;">100+</h3>
                        <small style="color: #A1887F;">Mangyan Artisans</small>
                    </div>
                    <div class="col-4">
                        <h3 class="fw-bold mb-0" style="color: #B85042;">15+</h3>
                        <small style="color: #A1887F;">Barangays in Mansalay</small>
                    </div>
                    <div class="col-4">
                        <h3 class="fw-bold mb-0" style="color: #B85042;">1000+</h3>
                        <small style="color: #A1887F;">Products Sold</small>
                    </div>
                </div>
                
                {{-- CTA Buttons --}}
                <div class="d-flex flex-wrap gap-3 justify-content-center">
                    <a href="#products" class="btn px-5 py-3 rounded-pill fw-bold" 
                       style="background: #B85042; color: white; transition: all 0.3s ease;"
                       onmouseover="this.style.background='#6D4C41'"
                       onmouseout="this.style.background='#B85042'">
                        Shop Mansalay Crafts →
                    </a>
                    <a href="/about" class="btn px-5 py-3 rounded-pill fw-bold" 
                       style="background: transparent; color: #6D4C41; border: 2px solid #C8925A; transition: all 0.3s ease;"
                       onmouseover="this.style.background='#EFEBE9'"
                       onmouseout="this.style.background='transparent'">
                        Learn Our Story
                    </a>
                </div>
            </div>
            
            {{-- Card Footer with Cultural Pattern --}}
            <div class="card-footer border-0 py-4" 
                 style="background: #EFEBE9;">
                <div class="d-flex justify-content-center gap-4">
                    <span style="width: 30px; height: 2px; background: #C8925A;"></span>
                    <span style="width: 15px; height: 2px; background: #C8925A;"></span>
                    <span style="width: 30px; height: 2px; background: #C8925A;"></span>
                    <span style="width: 15px; height: 2px; background: #C8925A;"></span>
                    <span style="width: 30px; height: 2px; background: #C8925A;"></span>
                </div>
                <p class="small mt-3 mb-0" style="color: #A1887F;">
                    <i class="bi bi-tree me-1"></i> Ethically Sourced from Mansalay · 
                    <i class="bi bi-heart me-1"></i> Directly Supporting Mangyan Communities of Oriental Mindoro
                </p>
            </div>
        </div>
    </div>
</div>

{{-- Products Section with Applied Color Palette --}}
<div class="container py-5" id="products" style="background: #FAFAFA;">
    {{-- Section Header --}}
    <div class="text-center mb-5">
        <span class="badge px-3 py-2 mb-3 rounded-pill" style="background: #EFEBE9; color: #6D4C41;">
            <i class="bi bi-pin-map-fill me-1"></i> Mansalay, Oriental Mindoro Collection
        </span>
        <h2 class="display-5 fw-bold mb-3" style="color: #6D4C41;">Featured Creations</h2>
        <p class="lead" style="color: #A1887F;">Handcrafted by Mangyan artisans from the mountains and coastal communities of Mansalay</p>
        <div class="mx-auto" style="width: 80px; height: 3px; background: #C8925A;"></div>
    </div>

    {{-- Products Grid --}}
    <div class="row g-4">
        @for($i = 1; $i <= 8; $i++)
        <div class="col-md-6 col-lg-3">
            <div class="card h-100 border-0 shadow-sm hover-card" 
                 style="background: white; border-radius: 20px; overflow: hidden;">
                
                {{-- Product Image Container --}}
                <div class="position-relative overflow-hidden" style="height: 260px; background: #EFEBE9;">
                    <img src="https://via.placeholder.com/300x260/D7CCC8/6D4C41?text=Mansalay+Craft+{{ $i }}" 
                         class="card-img-top h-100 w-100" 
                         style="object-fit: cover; transition: transform 0.4s ease;"
                         alt="Mangyan Craft from Mansalay {{ $i }}">
                    
                    {{-- Origin Badge --}}
                    <div class="position-absolute top-0 start-0 m-3">
                        <div style="background: #B85042; width: auto; padding: 5px 10px; border-radius: 20px; display: flex; align-items: center; gap: 5px;">
                            <i class="bi bi-geo-alt-fill" style="color: white; font-size: 10px;"></i>
                            <span style="color: white; font-size: 10px;">Mansalay</span>
                        </div>
                    </div>
                    
                    <span class="position-absolute bottom-0 end-0 m-3 px-3 py-1 rounded-pill small fw-bold"
                          style="background: #6D4C41; color: white;">
                        Handwoven
                    </span>
                </div>

                <div class="card-body text-center p-4">
                    <h6 class="fw-bold mb-2" style="color: #6D4C41;">Handcrafted Item {{ $i }}</h6>
                    <p class="small mb-2" style="color: #C8925A;">Mangyan Heritage · Mansalay</p>
                    
                    {{-- Material Tags --}}
                    <div class="d-flex justify-content-center gap-2 mb-3">
                        <span class="small px-2 py-1 rounded" style="background: #EFEBE9; color: #6D4C41;">Bamboo</span>
                        <span class="small px-2 py-1 rounded" style="background: #EFEBE9; color: #6D4C41;">Abaca</span>
                        <span class="small px-2 py-1 rounded" style="background: #EFEBE9; color: #6D4C41;">Rattan</span>
                    </div>
                    
                    <p class="price fw-bold fs-4 mb-3" style="color: #B85042;">₱{{ rand(150,600) }}</p>
                    
                    {{-- Rating --}}
                    <div class="small mb-3">
                        @for($star = 1; $star <= 5; $star++)
                            @if($star <= 4)
                                <span style="color: #C8925A;">★</span>
                            @else
                                <span style="color: #D7CCC8;">★</span>
                            @endif
                        @endfor
                        <span class="ms-2" style="color: #A1887F;">({{ rand(4, 128) }})</span>
                    </div>

                    <a href="/product/{{ $i }}" class="btn w-100 rounded-pill fw-bold" 
                       style="background: #6D4C41; color: white; transition: all 0.3s ease;"
                       onmouseover="this.style.background='#B85042'"
                       onmouseout="this.style.background='#6D4C41'">
                        View Details →
                    </a>
                </div>
            </div>
        </div>
        @endfor
    </div>

    {{-- View All Button --}}
    <div class="text-center mt-5">
        <a href="/products" class="btn btn-lg px-5 py-3 rounded-pill fw-bold" 
           style="background: #C8925A; color: #6D4C41; transition: all 0.3s ease;"
           onmouseover="this.style.background='#B85042'; this.style.color='white'"
           onmouseout="this.style.background='#C8925A'; this.style.color='#6D4C41'">
            Browse All Mansalay Products →
        </a>
    </div>
</div>

{{-- About Mansalay Section --}}
<div class="py-5" style="background: #EFEBE9;">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 mb-4 mb-lg-0">
                <div class="position-relative">
                    <img src="https://via.placeholder.com/600x450/D7CCC8/6D4C41?text=Mansalay+Oriental+Mindoro" 
                         class="img-fluid rounded-4 shadow" 
                         alt="Mansalay Oriental Mindoro"
                         style="object-fit: cover;">
                    <div class="position-absolute bottom-0 start-0 m-4">
                        <div class="p-3 rounded-4" style="background: rgba(107, 70, 65, 0.9); backdrop-filter: blur(5px);">
                            <p class="mb-0 text-white small">
                                <i class="bi bi-pin-map-fill me-1"></i> Municipality of Mansalay
                            </p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <span class="badge mb-3 px-3 py-2" style="background: #B85042; color: white;">Our Origin</span>
                <h2 style="color: #6D4C41;">Mansalay, Oriental Mindoro</h2>
                <p class="lead" style="color: #A1887F;">Home to the indigenous Mangyan communities and their centuries-old weaving traditions.</p>
                <p style="color: #6D4C41;">Nestled in the southern part of Oriental Mindoro, Mansalay is a municipality where Mangyan heritage thrives. The Hanunuo Mangyan, known for their distinct <strong class="fw-bold">Pakudos</strong> patterns and <strong class="fw-bold">ambahan</strong> poetry, continue to preserve their traditional crafts including weaving, bamboo carving, and beadwork.</p>
                
                <div class="row mt-4">
                    <div class="col-6">
                        <div class="d-flex align-items-center gap-2">
                            <i class="bi bi-basket fs-4" style="color: #B85042;"></i>
                            <div>
                                <h6 class="mb-0" style="color: #6D4C41;">Traditional Weaving</h6>
                                <small style="color: #A1887F;">Nito & Bamboo Crafts</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="d-flex align-items-center gap-2">
                            <i class="bi bi-diamond fs-4" style="color: #B85042;"></i>
                            <div>
                                <h6 class="mb-0" style="color: #6D4C41;">Pakudos Patterns</h6>
                                <small style="color: #A1887F;">Sacred Geometric Designs</small>
                            </div>
                        </div>
                    </div>
                </div>
                
                <a href="/about-mansalay" class="btn mt-4 rounded-pill px-4" 
                   style="background: #6D4C41; color: white;">
                    Discover Mansalay's Heritage →
                </a>
            </div>
        </div>
    </div>
</div>

{{-- Features Section with Forest Inspired Colors --}}
<div class="py-5" style="background: #A5D6A7;">
    <div class="container">
        <div class="row text-center g-4">
            <div class="col-md-4">
                <div class="p-4 rounded-4" style="background: rgba(255,255,255,0.9);">
                    <div class="mb-3">
                        <i class="bi bi-handbag fs-1" style="color: #6D4C41;"></i>
                    </div>
                    <h5 style="color: #6D4C41;">Handcrafted in Mansalay</h5>
                    <p style="color: #A1887F;">Each item is meticulously crafted by Mangyan artisans using traditional techniques passed down for generations.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="p-4 rounded-4" style="background: rgba(255,255,255,0.9);">
                    <div class="mb-3">
                        <i class="bi bi-tree fs-1" style="color: #6D4C41;"></i>
                    </div>
                    <h5 style="color: #6D4C41;">Sustainably Sourced</h5>
                    <p style="color: #A1887F;">Eco-friendly materials gathered from the forests and coastal areas of Oriental Mindoro.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="p-4 rounded-4" style="background: rgba(255,255,255,0.9);">
                    <div class="mb-3">
                        <i class="bi bi-heart fs-1" style="color: #6D4C41;"></i>
                    </div>
                    <h5 style="color: #6D4C41;">Support Mangyan Communities</h5>
                    <p style="color: #A1887F;">Every purchase directly supports the indigenous Mangyan families of Mansalay.</p>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Newsletter Section --}}
<div class="py-5" style="background: linear-gradient(135deg, #6D4C41 0%, #4a3227 100%);">
    <div class="container text-center">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">
                <h3 class="fw-bold mb-3" style="color: #EFEBE9;">Join Our Community</h3>
                <p style="color: #D7CCC8;">Be the first to know about new arrivals from Mansalay and Mangyan cultural stories.</p>
                <form class="row g-2 justify-content-center mt-4">
                    <div class="col-auto flex-grow-1" style="max-width: 300px;">
                        <input type="email" class="form-control form-control-lg rounded-pill" 
                               placeholder="Your email address"
                               style="border: none;">
                    </div>
                    <div class="col-auto">
                        <button type="submit" class="btn btn-lg rounded-pill px-4 fw-bold"
                                style="background: #C8925A; color: #6D4C41;">
                            Subscribe
                        </button>
                    </div>
                </form>
                <small style="color: #D7CCC8;" class="d-block mt-3">We respect your privacy. Unsubscribe anytime.</small>
            </div>
        </div>
    </div>
</div>

@endsection

{{-- Custom Styles --}}
@push('styles')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<style>
    .hover-card {
        transition: all 0.3s ease;
        cursor: pointer;
    }
    
    .hover-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 1.5rem 3rem rgba(0,0,0,.15) !important;
    }
    
    .hover-card:hover img {
        transform: scale(1.05);
    }
    
    .card-img-top {
        transition: transform 0.4s ease;
    }
    
    .tracking-wide {
        letter-spacing: 3px;
    }
    
    html {
        scroll-behavior: smooth;
    }
    
    @media (max-width: 768px) {
        .hero-fullscreen {
            min-height: 90vh;
            padding: 2rem 0;
        }
        
        .display-3 {
            font-size: 2rem;
        }
        
        .card-body {
            padding: 2rem !important;
        }
        
        .btn {
            padding: 0.75rem 1.5rem !important;
        }
    }
    
    /* Custom Scrollbar */
    ::-webkit-scrollbar {
        width: 8px;
    }
    
    ::-webkit-scrollbar-track {
        background: #EFEBE9;
    }
    
    ::-webkit-scrollbar-thumb {
        background: #C8925A;
        border-radius: 4px;
    }
    
    ::-webkit-scrollbar-thumb:hover {
        background: #6D4C41;
    }
</style>
@endpush

@push('scripts')
<script>
    // Smooth card click navigation
    document.querySelectorAll('.hover-card').forEach(card => {
        card.addEventListener('click', (e) => {
            if (!e.target.closest('.btn')) {
                const link = card.querySelector('a');
                if (link) window.location.href = link.href;
            }
        });
    });
    
    // Add hover effect to hero CTA buttons
    const heroButtons = document.querySelectorAll('.hero-fullscreen .btn');
    heroButtons.forEach(btn => {
        btn.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-2px)';
        });
        btn.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0)';
        });
    });
</script>
@endpush