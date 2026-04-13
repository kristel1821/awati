@extends('layouts.user')

@section('content')

<div class="purchase-page" style="background:  #fafafa ; min-height: 100vh;">
    <div > 
            <div >
                
                {{-- Tabs Navigation - Single Line (No Wrap) --}}
                <ul class="nav nav-tabs mb-4 justify-content-between" style="border-bottom: 2px solid   #cb9a82; flex-wrap: nowrap; overflow-x: visible; padding: 0 20px;" id="purchaseTab" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link " id="all-tab" data-bs-toggle="tab" data-bs-target="#all" type="button" role="tab"
                                style="border-radius: 50px 50px 0 0; color: #6D4C41; border: none; background: transparent; padding: 10px 20px; transition: all 0.3s ease; white-space: nowrap;">
                            <i class="bi bi-grid-3x3-gap-fill me-1"></i> All
                              <span class="badge ms-1 rounded-pill" style="background: #B85042; font-size: 10px;">74</span>
                        </button>
                    </li>
                    <div class="d-flex flex-grow-1 justify-content-around">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link fw-semibold" id="topay-tab" data-bs-toggle="tab" data-bs-target="#topay" type="button" role="tab"
                                    style="border-radius: 50px 50px 0 0; color: #A1887F; border: none; background: transparent; padding: 10px 20px; transition: all 0.3s ease; white-space: nowrap;">
                                <i class="bi bi-credit-card me-1"></i> To Pay
                                <span class="badge ms-1 rounded-pill" style="background: #B85042; font-size: 10px;">2</span>
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link fw-semibold" id="toship-tab" data-bs-toggle="tab" data-bs-target="#toship" type="button" role="tab"
                                    style="border-radius: 50px 50px 0 0; color: #A1887F; border: none; background: transparent; padding: 10px 20px; transition: all 0.3s ease; white-space: nowrap;">
                                <i class="bi bi-box-seam me-1"></i> To Ship
                                 <span class="badge ms-1 rounded-pill" style="background: #B85042; font-size: 10px;">8</span>
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link fw-semibold" id="toreceive-tab" data-bs-toggle="tab" data-bs-target="#toreceive" type="button" role="tab"
                                    style="border-radius: 50px 50px 0 0; color: #A1887F; border: none; background: transparent; padding: 10px 20px; transition: all 0.3s ease; white-space: nowrap;">
                                <i class="bi bi-truck me-1"></i> To Receive
                                  <span class="badge ms-1 rounded-pill" style="background: #B85042; font-size: 10px;">34</span>
                            </button>
                           
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link fw-semibold" id="completed-tab" data-bs-toggle="tab" data-bs-target="#completed" type="button" role="tab"
                                    style="border-radius: 50px 50px 0 0; color: #A1887F; border: none; background: transparent; padding: 10px 20px; transition: all 0.3s ease; white-space: nowrap;">
                                <i class="bi bi-check-circle me-1"></i> Completed
                                 <span class="badge ms-1 rounded-pill" style="background: #B85042; font-size: 10px;">20</span>
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link fw-semibold" id="cancelled-tab" data-bs-toggle="tab" data-bs-target="#cancelled" type="button" role="tab"
                                    style="border-radius: 50px 50px 0 0; color: #A1887F; border: none; background: transparent; padding: 10px 20px; transition: all 0.3s ease; white-space: nowrap;">
                                <i class="bi bi-x-circle me-1"></i> Cancelled
                                 <span class="badge ms-1 rounded-pill" style="background: #B85042; font-size: 10px;">8</span>
                            </button>
                        </li>
                    </div>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link fw-semibold" id="refund-tab" data-bs-toggle="tab" data-bs-target="#refund" type="button" role="tab"
                                style="border-radius: 50px 50px 0 0; color: #A1887F; border: none; background: transparent; padding: 10px 20px; transition: all 0.3s ease; white-space: nowrap;">
                            <i class="bi bi-arrow-return-left me-1"></i> Return/Refund
                             <span class="badge ms-1 rounded-pill" style="background: #B85042; font-size: 10px;">6</span>
                        </button>
                    </li>
                </ul>
                
                {{-- Tab Content --}}
                <div class="tab-content">
                    
                    {{-- All Tab --}}
                    <div class="tab-pane fade show active" id="all" role="tabpanel">
                        @if($allPurchases->isEmpty())
                            <div class="text-center py-5">
                                <i class="bi bi-bag fs-1" style="color: #C8925A;"></i>
                                <p class="mt-3" style="color: #A1887F;">No orders yet</p>
                            </div>
                        @else
                            <div class="d-flex flex-column gap-4">
                                @foreach($allPurchases as $item)
                                    @include('components.purchase-item', ['item' => $item])
                                @endforeach
                            </div>
                        @endif
                    </div>
                    
                    {{-- Other Tabs (Placeholder content) --}}
                    <div class="tab-pane fade" id="topay" role="tabpanel">
                        @if($toPayOrders->isEmpty())
                            <div class="text-center py-5">
                                <i class="bi bi-credit-card fs-1" style="color: #C8925A;"></i>
                                <p class="mt-3" style="color: #A1887F;">No pending payment orders</p>
                            </div>
                        @else
                            <div class="d-flex flex-column gap-4">
                                @foreach($toPayOrders as $item)
                                    @include('components.purchase-item', ['item' => $item])
                                @endforeach
                            </div>
                        @endif
                    </div>
                    <div class="tab-pane fade" id="toship" role="tabpanel">
                        @if($toShipOrders->isEmpty())
                            <div class="text-center py-5">
                                <i class="bi bi-box-seam fs-1" style="color: #C8925A;"></i>
                                <p class="mt-3" style="color: #A1887F;">No orders to ship</p>
                            </div>
                        @else
                            <div class="d-flex flex-column gap-4">
                                @foreach($toShipOrders as $item)
                                    @include('components.purchase-item', ['item' => $item])
                                @endforeach
                            </div>
                        @endif
                    </div>
                    <div class="tab-pane fade" id="toreceive" role="tabpanel">
                        @if($toReceiveOrders->isEmpty())
                            <div class="text-center py-5">
                                <i class="bi bi-truck fs-1" style="color: #C8925A;"></i>
                                <p class="mt-3" style="color: #A1887F;">No orders to receive</p>
                            </div>
                        @else
                            <div class="d-flex flex-column gap-4">
                                @foreach($toReceiveOrders as $item)
                                    @include('components.purchase-item', ['item' => $item])
                                @endforeach
                            </div>
                        @endif
                    </div>
                    <div class="tab-pane fade" id="completed" role="tabpanel">
                        @if($completedOrders->isEmpty())
                            <div class="text-center py-5">
                                <i class="bi bi-check-circle fs-1" style="color: #A5D6A7;"></i>
                                <p class="mt-3" style="color: #A1887F;">No completed orders</p>
                            </div>
                        @else
                            <div class="d-flex flex-column gap-4">
                                @foreach($completedOrders as $item)
                                    @include('components.purchase-item', ['item' => $item])
                                @endforeach
                            </div>
                        @endif
                    </div>
                    <div class="tab-pane fade" id="cancelled" role="tabpanel">
                        @if($cancelledOrders->isEmpty())
                            <div class="text-center py-5">
                                <i class="bi bi-x-circle fs-1" style="color: #B85042;"></i>
                                <p class="mt-3" style="color: #A1887F;">No cancelled orders</p>
                            </div>
                        @else
                            <div class="d-flex flex-column gap-4">
                                @foreach($cancelledOrders as $item)
                                    @include('components.purchase-item', ['item' => $item])
                                @endforeach
                            </div>
                        @endif
                    </div>
                    <div class="tab-pane fade" id="refund" role="tabpanel">
                        @if($refundOrders->isEmpty())
                            <div class="text-center py-5">
                                <i class="bi bi-arrow-return-left fs-1" style="color: #C8925A;"></i>
                                <p class="mt-3" style="color: #A1887F;">No return/refund requests</p>
                            </div>
                        @else
                            <div class="d-flex flex-column gap-4">
                                @foreach($refundOrders as $item)
                                    @include('components.purchase-item', ['item' => $item])
                                @endforeach
                            </div>
                        @endif
                    </div>
                    
                </div>
                
                {{-- View More --}}
                <div class="text-center mt-4 pt-3">
                    <a href="#" class="text-decoration-none" style="color: #C8925A;">
                        View All Orders <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
                
            </div>
        
        
    </div>
</div>

<style>
    .wishlist {
        margin: 20px 0;
    }
    .wishlist-item {
        display: flex;
        align-items: center;
        margin-bottom: 15px;
        border: 1px solid #ddd;
        padding: 10px;
        border-radius: 5px;
    }
    .wishlist-item-image {
        width: 100px;
        height: 100px;
        object-fit: cover;
        margin-right: 15px;
    }
    .wishlist-item-details {
        flex: 1;
    }
    .wishlist-item-actions button {
        margin-right: 10px;
    }
</style>
@endsection

@push('styles')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<style>
    /* Active tab styling */
    .nav-link.active {
        color: #B85042 !important;
        border-bottom: 3px solid #B85042 !important;
        background: transparent !important;
    }
    
    .nav-link:hover {
        color: #C8925A !important;
    }
    
    /* Smooth transitions */
    .purchase-item {
        transition: all 0.3s ease;
    }
    
    /* Make card larger and wider */
    .container {
        max-width: 1400px !important;
    }
    
    /* Responsive */
    @media (max-width: 992px) {
        .container {
            max-width: 100% !important;
            padding-left: 20px;
            padding-right: 20px;
        }
        
        .card-header,
        .card-body {
            min-width: auto;
        }
    }
    
    @media (max-width: 768px) {
        .purchase-page {
            padding: 20px 0;
        }
        
        .card-body {
            padding: 20px !important;
        }
        
        .purchase-item {
            padding: 15px !important;
        }
    }
</style>
@endpush