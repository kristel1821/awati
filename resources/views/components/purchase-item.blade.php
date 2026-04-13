@props(['item'])

<div class="purchase-item" style="background: white; border-radius: 20px; padding: 20px; border: 1px solid #EFEBE9; transition: all 0.3s ease;" 
     onmouseover="this.style.borderColor='#C8925A'; this.style.boxShadow='0 5px 20px rgba(0,0,0,0.05)'" 
     onmouseout="this.style.borderColor='#EFEBE9'; this.style.boxShadow='none'">
    <div class="row align-items-center">
        <div class="col-md-5 col-lg-4">
            <div class="d-flex gap-3">
                <div style="width: 90px; height: 90px; background: #EFEBE9; border-radius: 16px; overflow: hidden;">
                    <img src="{{ $item['image_url'] }}" alt="Product Image" style="width: 100%; height: 100%; object-fit: cover;">
                </div>
                <div>
                    <p class="mb-1 fw-bold" style="color: #6D4C41;">{{ $item['name'] }}</p>
                    <small style="color: #C8925A;">Variation: {{ $item['variation'] }}</small>
                    <div class="mt-1">
                        @if($item['status'] === 'COMPLETED')
                            <span class="badge rounded-pill" style="background: #A5D6A7; color: #2E5E2E; font-size: 10px;">
                                <i class="bi bi-check-circle-fill me-1" style="font-size: 8px;"></i> Delivered
                            </span>
                        @elseif($item['status'] === 'TO_SHIP')
                            <span class="badge rounded-pill" style="background: #FFE5B4; color: #C8925A; font-size: 10px;">
                                <i class="bi bi-clock-fill me-1" style="font-size: 8px;"></i> To Ship
                            </span>
                        @elseif($item['status'] === 'TO_RECEIVE')
                            <span class="badge rounded-pill" style="background: #EFEBE9; color: #6D4C41; font-size: 10px;">
                                <i class="bi bi-truck me-1" style="font-size: 8px;"></i> To Receive
                            </span>
                        @elseif($item['status'] === 'TO_PAY')
                            <span class="badge rounded-pill" style="background: #FFE5B4; color: #C8925A; font-size: 10px;">
                                <i class="bi bi-credit-card me-1" style="font-size: 8px;"></i> To Pay
                            </span>
                        @elseif($item['status'] === 'CANCELLED')
                            <span class="badge rounded-pill" style="background: #FFCDD2; color: #B85042; font-size: 10px;">
                                <i class="bi bi-x-circle me-1" style="font-size: 8px;"></i> Cancelled
                            </span>
                        @elseif($item['status'] === 'REFUND')
                            <span class="badge rounded-pill" style="background: #FFE5B4; color: #C8925A; font-size: 10px;">
                                <i class="bi bi-arrow-return-left me-1" style="font-size: 8px;"></i> Refund
                            </span>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-2 text-md-center mt-3 mt-md-0">
            <p class="mb-0" style="color: #B85042; font-weight: 700; font-size: 1.2rem;">₱{{ $item['price'] }}</p>
            <small class="text-decoration-line-through" style="color: #A1887F;">₱{{ $item['original_price'] }}</small>
        </div>
        <div class="col-md-5 mt-3 mt-md-0">
            <div class="d-flex gap-2 justify-content-md-end flex-wrap">
                <button class="btn rounded-pill px-3 py-1 btn-sm" style="background: #EFEBE9; color: #6D4C41; transition: all 0.3s ease;"
                        onmouseover="this.style.background='#C8925A'; this.style.color='white'"
                        onmouseout="this.style.background='#EFEBE9'; this.style.color='#6D4C41'">
                    <i class="bi bi-star me-1"></i> Rate
                </button>
                <button class="btn rounded-pill px-3 py-1 btn-sm" style="background: #EFEBE9; color: #6D4C41; transition: all 0.3s ease;"
                        onmouseover="this.style.background='#C8925A'; this.style.color='white'"
                        onmouseout="this.style.background='#EFEBE9'; this.style.color='#6D4C41'">
                    <i class="bi bi-chat me-1"></i> Contact
                </button>
                <button class="btn rounded-pill px-3 py-1 btn-sm" style="background: #B85042; color: white; transition: all 0.3s ease;"
                        onmouseover="this.style.background='#6D4C41'"
                        onmouseout="this.style.background='#B85042'">
                    <i class="bi bi-cart-plus me-1"></i> Buy Again
                </button>
            </div>
        </div>
    </div>
</div>
