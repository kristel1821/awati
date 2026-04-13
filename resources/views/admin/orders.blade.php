@extends('layouts.admin')

@section('content')

<div class="admin-orders" style="background: linear-gradient(135deg, #FAFAFA 0%, #EFEBE9 100%); min-height: 100vh;">
    <div >
        
        {{-- Tabs Navigation --}}
        <div class="tabs-wrapper" style="overflow-x: auto; overflow-y: hidden; white-space: nowrap; -webkit-overflow-scrolling: touch; margin-bottom: 24px; border-bottom: 2px solid #cb9a82;">
            <ul class="nav nav-tabs d-inline-flex justify-content-between" style="gap: 5px; flex-wrap: nowrap; width: 100%;" id="orderTab" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active fw-semibold" id="all-tab" data-bs-toggle="tab" data-bs-target="#all" type="button" role="tab"
                            style="border-radius: 50px 50px 0 0; color: #6D4C41; border: none; background: transparent; padding: 10px 20px; transition: all 0.3s ease; white-space: nowrap;">
                        <i class="bi bi-grid-3x3-gap-fill me-1"></i> All
                        <span class="badge ms-1 rounded-pill" style="background: #B85042; font-size: 10px;">156</span>
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link fw-semibold" id="topay-tab" data-bs-toggle="tab" data-bs-target="#topay" type="button" role="tab"
                            style="border-radius: 50px 50px 0 0; color: #A1887F; border: none; background: transparent; padding: 10px 20px; transition: all 0.3s ease; white-space: nowrap;">
                        <i class="bi bi-credit-card me-1"></i> To Pay
                        <span class="badge ms-1 rounded-pill" style="background: #C8925A; font-size: 10px;">8</span>
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link fw-semibold" id="toship-tab" data-bs-toggle="tab" data-bs-target="#toship" type="button" role="tab"
                            style="border-radius: 50px 50px 0 0; color: #A1887F; border: none; background: transparent; padding: 10px 20px; transition: all 0.3s ease; white-space: nowrap;">
                        <i class="bi bi-box-seam me-1"></i> To Ship
                        <span class="badge ms-1 rounded-pill" style="background: #C8925A; font-size: 10px;">15</span>
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link fw-semibold" id="toreceive-tab" data-bs-toggle="tab" data-bs-target="#toreceive" type="button" role="tab"
                            style="border-radius: 50px 50px 0 0; color: #A1887F; border: none; background: transparent; padding: 10px 20px; transition: all 0.3s ease; white-space: nowrap;">
                        <i class="bi bi-truck me-1"></i> To Receive
                        <span class="badge ms-1 rounded-pill" style="background: #C8925A; font-size: 10px;">12</span>
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link fw-semibold" id="completed-tab" data-bs-toggle="tab" data-bs-target="#completed" type="button" role="tab"
                            style="border-radius: 50px 50px 0 0; color: #A1887F; border: none; background: transparent; padding: 10px 20px; transition: all 0.3s ease; white-space: nowrap;">
                        <i class="bi bi-check-circle me-1"></i> Completed
                        <span class="badge ms-1 rounded-pill" style="background: #A5D6A7; font-size: 10px; color: #2E5E2E;">98</span>
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link fw-semibold" id="cancelled-tab" data-bs-toggle="tab" data-bs-target="#cancelled" type="button" role="tab"
                            style="border-radius: 50px 50px 0 0; color: #A1887F; border: none; background: transparent; padding: 10px 20px; transition: all 0.3s ease; white-space: nowrap;">
                        <i class="bi bi-x-circle me-1"></i> Cancelled
                        <span class="badge ms-1 rounded-pill" style="background: #EFEBE9; font-size: 10px; color: #A1887F;">12</span>
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link fw-semibold" id="returnrefund-tab" data-bs-toggle="tab" data-bs-target="#returnrefund" type="button" role="tab"
                            style="border-radius: 50px 50px 0 0; color: #A1887F; border: none; background: transparent; padding: 10px 20px; transition: all 0.3s ease; white-space: nowrap;">
                        <i class="bi bi-arrow-counterclockwise me-1"></i> Return/Refund
                        <span class="badge ms-1 rounded-pill" style="background: #EFEBE9; font-size: 10px; color: #A1887F;">3</span>
                    </button>
                </li>
            </ul>
        </div>
        
        {{-- Orders Table --}}
        <div class=" shadow-lg" background: white;">
            <div class="table-responsive">
                <table class="table mb-0" style="margin: 0;">
                    <thead style="background: linear-gradient(135deg, #6D4C41 0%, #4a3227 100%);">
                        <tr>
                            <th class="py-3 px-4" style="color: white; font-weight: 600; border: none;">#</th>
                            <th class="py-3" style="color: white; font-weight: 600; border: none;">Order ID</th>
                            <th class="py-3" style="color: white; font-weight: 600; border: none;">Customer Name</th>
                            <th class="py-3" style="color: white; font-weight: 600; border: none;">Items</th>
                            <th class="py-3" style="color: white; font-weight: 600; border: none;">Total Amount</th>
                            <th class="py-3" style="color: white; font-weight: 600; border: none;">Status</th>
                            <th class="py-3" style="color: white; font-weight: 600; border: none;">Date</th>
                            <th class="py-3" style="color: white; font-weight: 600; border: none;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        {{-- Order Row 1 --}}
                        <tr style="border-bottom: 1px solid #EFEBE9;">
                            <td class="py-3 px-4">
                                <span class="fw-semibold" style="color: #6D4C41;">1</span>
                            </td>
                            <td class="py-3">
                                <span class="fw-semibold" style="color: #6D4C41;">#ORD-001</span>
                            </td>
                            <td class="py-3">
                                <div class="d-flex align-items-center gap-2">
                                    <div style="width: 32px; height: 32px; background: #EFEBE9; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                        <i class="bi bi-person-fill" style="color: #C8925A; font-size: 14px;"></i>
                                    </div>
                                    <span style="color: #6D4C41;">Jane Dela Cruz</span>
                                </div>
                            </td>
                            <td class="py-3" style="color: #A1887F;">3 items</td>
                            <td class="py-3" style="color: #B85042; font-weight: 700;">₱1,500</td>
                            <td class="py-3">
                                <span class="badge rounded-pill px-3 py-1" style="background: #A5D6A7; color: #2E5E2E;">
                                    <i class="bi bi-check-circle-fill me-1" style="font-size: 10px;"></i> Completed
                                </span>
                            </td>
                            <td class="py-3" style="color: #A1887F;">April 10, 2026</td>
                            <td class="py-3">
                                <div class="d-flex gap-2">
                                    <a href="#" class="btn btn-sm rounded-pill px-3" style="background: #EFEBE9; color: #C8925A; transition: all 0.3s ease;"
                                       onmouseover="this.style.background='#C8925A'; this.style.color='white'"
                                       onmouseout="this.style.background='#EFEBE9'; this.style.color='#C8925A'">
                                        <i class="bi bi-eye"></i> View
                                    </a>
                                    <a href="#" class="btn btn-sm rounded-pill px-3" style="background: #ffe5e5; color: #B85042; transition: all 0.3s ease;"
                                       onmouseover="this.style.background='#B85042'; this.style.color='white'"
                                       onmouseout="this.style.background='#ffe5e5'; this.style.color='#B85042'">
                                        <i class="bi bi-x-circle"></i> Cancel
                                    </a>
                                </div>
                             </td>
                         </tr>
                        
                        {{-- Order Row 2 --}}
                        <tr style="border-bottom: 1px solid #EFEBE9;">
                            <td class="py-3 px-4">
                                <span class="fw-semibold" style="color: #6D4C41;">2</span>
                             </td>
                            <td class="py-3">
                                <span class="fw-semibold" style="color: #6D4C41;">#ORD-002</span>
                             </td>
                            <td class="py-3">
                                <div class="d-flex align-items-center gap-2">
                                    <div style="width: 32px; height: 32px; background: #EFEBE9; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                        <i class="bi bi-person-fill" style="color: #C8925A; font-size: 14px;"></i>
                                    </div>
                                    <span style="color: #6D4C41;">John Santos</span>
                                </div>
                             </td>
                            <td class="py-3" style="color: #A1887F;">2 items</td>
                            <td class="py-3" style="color: #B85042; font-weight: 700;">₱850</td>
                            <td class="py-3">
                                <span class="badge rounded-pill px-3 py-1" style="background: #FFE5B4; color: #C8925A;">
                                    <i class="bi bi-clock-fill me-1" style="font-size: 10px;"></i> To Ship
                                </span>
                             </td>
                            <td class="py-3" style="color: #A1887F;">April 09, 2026</td>
                            <td class="py-3">
                                <div class="d-flex gap-2">
                                    <a href="#" class="btn btn-sm rounded-pill px-3" style="background: #EFEBE9; color: #C8925A; transition: all 0.3s ease;"
                                       onmouseover="this.style.background='#C8925A'; this.style.color='white'"
                                       onmouseout="this.style.background='#EFEBE9'; this.style.color='#C8925A'">
                                        <i class="bi bi-eye"></i> View
                                    </a>
                                    <a href="#" class="btn btn-sm rounded-pill px-3" style="background: #ffe5e5; color: #B85042; transition: all 0.3s ease;"
                                       onmouseover="this.style.background='#B85042'; this.style.color='white'"
                                       onmouseout="this.style.background='#ffe5e5'; this.style.color='#B85042'">
                                        <i class="bi bi-x-circle"></i> Cancel
                                    </a>
                                </div>
                             </td>
                         </tr>
                        
                        {{-- Order Row 3 --}}
                        <tr style="border-bottom: 1px solid #EFEBE9;">
                            <td class="py-3 px-4">
                                <span class="fw-semibold" style="color: #6D4C41;">3</span>
                             </td>
                            <td class="py-3">
                                <span class="fw-semibold" style="color: #6D4C41;">#ORD-003</span>
                             </td>
                            <td class="py-3">
                                <div class="d-flex align-items-center gap-2">
                                    <div style="width: 32px; height: 32px; background: #EFEBE9; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                        <i class="bi bi-person-fill" style="color: #C8925A; font-size: 14px;"></i>
                                    </div>
                                    <span style="color: #6D4C41;">Maria Reyes</span>
                                </div>
                             </td>
                            <td class="py-3" style="color: #A1887F;">5 items</td>
                            <td class="py-3" style="color: #B85042; font-weight: 700;">₱2,350</td>
                            <td class="py-3">
                                <span class="badge rounded-pill px-3 py-1" style="background: #EFEBE9; color: #6D4C41;">
                                    <i class="bi bi-truck me-1" style="font-size: 10px;"></i> To Receive
                                </span>
                             </td>
                            <td class="py-3" style="color: #A1887F;">April 08, 2026</td>
                            <td class="py-3">
                                <div class="d-flex gap-2">
                                    <a href="#" class="btn btn-sm rounded-pill px-3" style="background: #EFEBE9; color: #C8925A; transition: all 0.3s ease;"
                                       onmouseover="this.style.background='#C8925A'; this.style.color='white'"
                                       onmouseout="this.style.background='#EFEBE9'; this.style.color='#C8925A'">
                                        <i class="bi bi-eye"></i> View
                                    </a>
                                    <a href="#" class="btn btn-sm rounded-pill px-3" style="background: #ffe5e5; color: #B85042; transition: all 0.3s ease;"
                                       onmouseover="this.style.background='#B85042'; this.style.color='white'"
                                       onmouseout="this.style.background='#ffe5e5'; this.style.color='#B85042'">
                                        <i class="bi bi-x-circle"></i> Cancel
                                    </a>
                                </div>
                             </td>
                         </tr>
                        
                        {{-- Order Row 4 --}}
                        <tr style="border-bottom: 1px solid #EFEBE9;">
                            <td class="py-3 px-4">
                                <span class="fw-semibold" style="color: #6D4C41;">4</span>
                             </td>
                            <td class="py-3">
                                <span class="fw-semibold" style="color: #6D4C41;">#ORD-004</span>
                             </td>
                            <td class="py-3">
                                <div class="d-flex align-items-center gap-2">
                                    <div style="width: 32px; height: 32px; background: #EFEBE9; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                        <i class="bi bi-person-fill" style="color: #C8925A; font-size: 14px;"></i>
                                    </div>
                                    <span style="color: #6D4C41;">Pedro Fernandez</span>
                                </div>
                             </td>
                            <td class="py-3" style="color: #A1887F;">1 item</td>
                            <td class="py-3" style="color: #B85042; font-weight: 700;">₱350</td>
                            <td class="py-3">
                                <span class="badge rounded-pill px-3 py-1" style="background: #FFE5B4; color: #C8925A;">
                                    <i class="bi bi-credit-card me-1" style="font-size: 10px;"></i> To Pay
                                </span>
                             </td>
                            <td class="py-3" style="color: #A1887F;">April 07, 2026</td>
                            <td class="py-3">
                                <div class="d-flex gap-2">
                                    <a href="#" class="btn btn-sm rounded-pill px-3" style="background: #EFEBE9; color: #C8925A; transition: all 0.3s ease;"
                                       onmouseover="this.style.background='#C8925A'; this.style.color='white'"
                                       onmouseout="this.style.background='#EFEBE9'; this.style.color='#C8925A'">
                                        <i class="bi bi-eye"></i> View
                                    </a>
                                    <a href="#" class="btn btn-sm rounded-pill px-3" style="background: #ffe5e5; color: #B85042; transition: all 0.3s ease;"
                                       onmouseover="this.style.background='#B85042'; this.style.color='white'"
                                       onmouseout="this.style.background='#ffe5e5'; this.style.color='#B85042'">
                                        <i class="bi bi-x-circle"></i> Cancel
                                    </a>
                                </div>
                             </td>
                         </tr>
                        
                        {{-- Order Row 5 --}}
                        <tr style="border-bottom: 1px solid #EFEBE9;">
                            <td class="py-3 px-4">
                                <span class="fw-semibold" style="color: #6D4C41;">5</span>
                             </td>
                            <td class="py-3">
                                <span class="fw-semibold" style="color: #6D4C41;">#ORD-005</span>
                             </td>
                            <td class="py-3">
                                <div class="d-flex align-items-center gap-2">
                                    <div style="width: 32px; height: 32px; background: #EFEBE9; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                        <i class="bi bi-person-fill" style="color: #C8925A; font-size: 14px;"></i>
                                    </div>
                                    <span style="color: #6D4C41;">Ana Garcia</span>
                                </div>
                             </td>
                            <td class="py-3" style="color: #A1887F;">4 items</td>
                            <td class="py-3" style="color: #B85042; font-weight: 700;">₱1,890</td>
                            <td class="py-3">
                                <span class="badge rounded-pill px-3 py-1" style="background: #EFEBE9; color: #A1887F;">
                                    <i class="bi bi-x-circle-fill me-1" style="font-size: 10px;"></i> Cancelled
                                </span>
                             </td>
                            <td class="py-3" style="color: #A1887F;">April 05, 2026</td>
                            <td class="py-3">
                                <div class="d-flex gap-2">
                                    <a href="#" class="btn btn-sm rounded-pill px-3" style="background: #EFEBE9; color: #C8925A; transition: all 0.3s ease;"
                                       onmouseover="this.style.background='#C8925A'; this.style.color='white'"
                                       onmouseout="this.style.background='#EFEBE9'; this.style.color='#C8925A'">
                                        <i class="bi bi-eye"></i> View
                                    </a>
                                    <a href="#" class="btn btn-sm rounded-pill px-3" style="background: #ffe5e5; color: #B85042; transition: all 0.3s ease;"
                                       onmouseover="this.style.background='#B85042'; this.style.color='white'"
                                       onmouseout="this.style.background='#ffe5e5'; this.style.color='#B85042'">
                                        <i class="bi bi-arrow-repeat"></i> Restore
                                    </a>
                                </div>
                             </td>
                         </tr>
                    </tbody>
                </table>
            </div>
            
            {{-- Pagination --}}
            <div class="card-footer border-0 py-3 px-4" style="background: #FAFAFA;">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                    <small style="color: #A1887F;">Showing 1 to 5 of 156 orders</small>
                    <nav>
                        <ul class="pagination mb-0">
                            <li class="page-item disabled">
                                <a class="page-link rounded-circle me-2" href="#" style="color: #A1887F; border: none; background: #EFEBE9; width: 35px; height: 35px; display: flex; align-items: center; justify-content: center;">&laquo;</a>
                            </li>
                            <li class="page-item active">
                                <a class="page-link rounded-circle me-2" href="#" style="background: #B85042; color: white; border: none; width: 35px; height: 35px; display: flex; align-items: center; justify-content: center;">1</a>
                            </li>
                            <li class="page-item">
                                <a class="page-link rounded-circle me-2" href="#" style="color: #6D4C41; border: none; background: #EFEBE9; width: 35px; height: 35px; display: flex; align-items: center; justify-content: center;">2</a>
                            </li>
                            <li class="page-item">
                                <a class="page-link rounded-circle me-2" href="#" style="color: #6D4C41; border: none; background: #EFEBE9; width: 35px; height: 35px; display: flex; align-items: center; justify-content: center;">3</a>
                            </li>
                            <li class="page-item">
                                <a class="page-link rounded-circle" href="#" style="color: #6D4C41; border: none; background: #EFEBE9; width: 35px; height: 35px; display: flex; align-items: center; justify-content: center;">&raquo;</a>
                            </li>
                        </ul>
                    </nav>
                </div>
            </div>
        </div>
    </div>
</div>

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
    
    /* Table hover effect */
    .table tbody tr:hover {
        background: #FAFAFA;
    }
    
    /* Smooth transitions */
    .btn, .page-link, .form-control, .form-select {
        transition: all 0.3s ease;
    }
    
    /* Focus styles */
    .form-control:focus, .form-select:focus {
        border-color: #C8925A !important;
        box-shadow: 0 0 0 3px rgba(200, 146, 90, 0.15) !important;
        outline: none;
    }
    
    /* Custom scrollbar */
    ::-webkit-scrollbar {
        width: 8px;
        height: 8px;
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
    
    /* Hide scrollbar for cleaner look on Webkit browsers */
    .tabs-wrapper::-webkit-scrollbar {
        height: 3px;
    }
    
    .tabs-wrapper::-webkit-scrollbar-track {
        background: #EFEBE9;
        border-radius: 10px;
    }
    
    .tabs-wrapper::-webkit-scrollbar-thumb {
        background: #C8925A;
        border-radius: 10px;
    }
    
    /* Responsive */
    @media (max-width: 768px) {
        .admin-orders {
            padding: 20px 0;
        }
        
        .container-fluid {
            padding-left: 16px !important;
            padding-right: 16px !important;
        }
    }
</style>
@endpush