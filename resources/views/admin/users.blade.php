@extends('layouts.admin')

@section('content')

<div class="admin-users" style="background: linear-gradient(135deg, #FAFAFA 0%, #EFEBE9 100%); min-height: 100vh; padding: 30px 0;">
    <div class="container-fluid px-4">
        
        {{-- Header with Add Button and Search --}}
        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
            <div>
                <h4 style="color: #6D4C41; font-weight: 600; margin: 0;">
                    <i class="bi bi-people me-2" style="color: #C8925A;"></i>
                    User List
                </h4>
                <small style="color: #A1887F;">Total users: 350</small>
            </div>
            <div class="d-flex gap-3">
                <div class="position-relative">
                    <i class="bi bi-search position-absolute start-0 top-50 translate-middle-y ms-3" style="color: #C8925A;"></i>
                    <input type="text" class="form-control rounded-pill ps-5" 
                           placeholder="Search users..." 
                           style="border: 2px solid #EFEBE9; padding: 8px 15px; width: 250px;">
                </div>
                <a href="#" class="btn rounded-pill px-4 py-2 fw-semibold" 
                   style="background: #B85042; color: white; transition: all 0.3s ease;"
                   onmouseover="this.style.background='#6D4C41'; this.style.transform='translateY(-2px)'"
                   onmouseout="this.style.background='#B85042'; this.style.transform='translateY(0)'">
                    <i class="bi bi-person-plus me-2"></i> Add New User
                </a>
            </div>
        </div>
        
        {{-- Users Table --}}
        <div class=" shadow-lg" background: white;">
            <div class="table-responsive">
                <table class="table mb-0" style="margin: 0;">
                    <thead style="background: linear-gradient(135deg, #6D4C41 0%, #4a3227 100%);">
                        <tr>
                            <th class="py-3 px-4" style="color: white; font-weight: 600; border: none;">#</th>
                            <th class="py-3" style="color: white; font-weight: 600; border: none;">Name</th>
                            <th class="py-3" style="color: white; font-weight: 600; border: none;">Email</th>
                            <th class="py-3" style="color: white; font-weight: 600; border: none;">Role</th>
                            <th class="py-3" style="color: white; font-weight: 600; border: none;">Status</th>
                            <th class="py-3" style="color: white; font-weight: 600; border: none;">Joined Date</th>
                            <th class="py-3" style="color: white; font-weight: 600; border: none;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        {{-- User Row 1 --}}
                        <tr style="border-bottom: 1px solid #EFEBE9;">
                            <td class="py-3 px-4">
                                <span class="fw-semibold" style="color: #6D4C41;">1</span>
                            </td>
                            <td class="py-3">
                                <div class="d-flex align-items-center gap-2">
                                    <div style="width: 35px; height: 35px; background: #EFEBE9; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                        <i class="bi bi-person-fill" style="color: #C8925A;"></i>
                                    </div>
                                    <span class="fw-semibold" style="color: #6D4C41;">John Dela Cruz</span>
                                </div>
                            </td>
                            <td class="py-3" style="color: #A1887F;">john@example.com</td>
                            <td class="py-3">
                                <span class="badge rounded-pill px-3 py-1" style="background: #6D4C41; color: white;">Admin</span>
                            </td>
                            <td class="py-3">
                                <span class="badge rounded-pill px-3 py-1" style="background: #A5D6A7; color: #2E5E2E;">
                                    <i class="bi bi-check-circle-fill me-1" style="font-size: 10px;"></i> Active
                                </span>
                            </td>
                            <td class="py-3" style="color: #A1887F;">Jan 15, 2024</td>
                            <td class="py-3">
                                <div class="d-flex gap-2">
                                    <a href="#" class="btn btn-sm rounded-pill px-3" style="background: #EFEBE9; color: #C8925A; transition: all 0.3s ease;"
                                       onmouseover="this.style.background='#C8925A'; this.style.color='white'"
                                       onmouseout="this.style.background='#EFEBE9'; this.style.color='#C8925A'">
                                        <i class="bi bi-pencil"></i> Edit
                                    </a>
                                    <a href="#" class="btn btn-sm rounded-pill px-3" style="background: #ffe5e5; color: #B85042; transition: all 0.3s ease;"
                                       onmouseover="this.style.background='#B85042'; this.style.color='white'"
                                       onmouseout="this.style.background='#ffe5e5'; this.style.color='#B85042'">
                                        <i class="bi bi-trash3"></i> Delete
                                    </a>
                                </div>
                            </td>
                        </tr>
                        
                        {{-- User Row 2 --}}
                        <tr style="border-bottom: 1px solid #EFEBE9;">
                            <td class="py-3 px-4">
                                <span class="fw-semibold" style="color: #6D4C41;">2</span>
                            </td>
                            <td class="py-3">
                                <div class="d-flex align-items-center gap-2">
                                    <div style="width: 35px; height: 35px; background: #EFEBE9; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                        <i class="bi bi-person-fill" style="color: #C8925A;"></i>
                                    </div>
                                    <span class="fw-semibold" style="color: #6D4C41;">Maria Santos</span>
                                </div>
                            </td>
                            <td class="py-3" style="color: #A1887F;">maria@example.com</td>
                            <td class="py-3">
                                <span class="badge rounded-pill px-3 py-1" style="background: #C8925A; color: white;">Customer</span>
                            </td>
                            <td class="py-3">
                                <span class="badge rounded-pill px-3 py-1" style="background: #A5D6A7; color: #2E5E2E;">
                                    <i class="bi bi-check-circle-fill me-1" style="font-size: 10px;"></i> Active
                                </span>
                            </td>
                            <td class="py-3" style="color: #A1887F;">Feb 20, 2024</td>
                            <td class="py-3">
                                <div class="d-flex gap-2">
                                    <a href="#" class="btn btn-sm rounded-pill px-3" style="background: #EFEBE9; color: #C8925A; transition: all 0.3s ease;"
                                       onmouseover="this.style.background='#C8925A'; this.style.color='white'"
                                       onmouseout="this.style.background='#EFEBE9'; this.style.color='#C8925A'">
                                        <i class="bi bi-pencil"></i> Edit
                                    </a>
                                    <a href="#" class="btn btn-sm rounded-pill px-3" style="background: #ffe5e5; color: #B85042; transition: all 0.3s ease;"
                                       onmouseover="this.style.background='#B85042'; this.style.color='white'"
                                       onmouseout="this.style.background='#ffe5e5'; this.style.color='#B85042'">
                                        <i class="bi bi-trash3"></i> Delete
                                    </a>
                                </div>
                            </td>
                        </tr>
                        
                        {{-- User Row 3 --}}
                        <tr style="border-bottom: 1px solid #EFEBE9;">
                            <td class="py-3 px-4">
                                <span class="fw-semibold" style="color: #6D4C41;">3</span>
                            </td>
                            <td class="py-3">
                                <div class="d-flex align-items-center gap-2">
                                    <div style="width: 35px; height: 35px; background: #EFEBE9; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                        <i class="bi bi-person-fill" style="color: #C8925A;"></i>
                                    </div>
                                    <span class="fw-semibold" style="color: #6D4C41;">Pedro Reyes</span>
                                </div>
                            </td>
                            <td class="py-3" style="color: #A1887F;">pedro@example.com</td>
                            <td class="py-3">
                                <span class="badge rounded-pill px-3 py-1" style="background: #C8925A; color: white;">Customer</span>
                            </td>
                            <td class="py-3">
                                <span class="badge rounded-pill px-3 py-1" style="background: #A5D6A7; color: #2E5E2E;">
                                    <i class="bi bi-check-circle-fill me-1" style="font-size: 10px;"></i> Active
                                </span>
                            </td>
                            <td class="py-3" style="color: #A1887F;">Mar 05, 2024</td>
                            <td class="py-3">
                                <div class="d-flex gap-2">
                                    <a href="#" class="btn btn-sm rounded-pill px-3" style="background: #EFEBE9; color: #C8925A; transition: all 0.3s ease;"
                                       onmouseover="this.style.background='#C8925A'; this.style.color='white'"
                                       onmouseout="this.style.background='#EFEBE9'; this.style.color='#C8925A'">
                                        <i class="bi bi-pencil"></i> Edit
                                    </a>
                                    <a href="#" class="btn btn-sm rounded-pill px-3" style="background: #ffe5e5; color: #B85042; transition: all 0.3s ease;"
                                       onmouseover="this.style.background='#B85042'; this.style.color='white'"
                                       onmouseout="this.style.background='#ffe5e5'; this.style.color='#B85042'">
                                        <i class="bi bi-trash3"></i> Delete
                                    </a>
                                </div>
                            </td>
                        </tr>
                        
                        {{-- User Row 4 --}}
                        <tr style="border-bottom: 1px solid #EFEBE9;">
                            <td class="py-3 px-4">
                                <span class="fw-semibold" style="color: #6D4C41;">4</span>
                            </td>
                            <td class="py-3">
                                <div class="d-flex align-items-center gap-2">
                                    <div style="width: 35px; height: 35px; background: #EFEBE9; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                        <i class="bi bi-person-fill" style="color: #C8925A;"></i>
                                    </div>
                                    <span class="fw-semibold" style="color: #6D4C41;">Ana Garcia</span>
                                </div>
                            </td>
                            <td class="py-3" style="color: #A1887F;">ana@example.com</td>
                            <td class="py-3">
                                <span class="badge rounded-pill px-3 py-1" style="background: #C8925A; color: white;">Customer</span>
                            </td>
                            <td class="py-3">
                                <span class="badge rounded-pill px-3 py-1" style="background: #FFE5B4; color: #C8925A;">
                                    <i class="bi bi-clock-fill me-1" style="font-size: 10px;"></i> Pending
                                </span>
                            </td>
                            <td class="py-3" style="color: #A1887F;">Apr 10, 2024</td>
                            <td class="py-3">
                                <div class="d-flex gap-2">
                                    <a href="#" class="btn btn-sm rounded-pill px-3" style="background: #EFEBE9; color: #C8925A; transition: all 0.3s ease;"
                                       onmouseover="this.style.background='#C8925A'; this.style.color='white'"
                                       onmouseout="this.style.background='#EFEBE9'; this.style.color='#C8925A'">
                                        <i class="bi bi-pencil"></i> Edit
                                    </a>
                                    <a href="#" class="btn btn-sm rounded-pill px-3" style="background: #ffe5e5; color: #B85042; transition: all 0.3s ease;"
                                       onmouseover="this.style.background='#B85042'; this.style.color='white'"
                                       onmouseout="this.style.background='#ffe5e5'; this.style.color='#B85042'">
                                        <i class="bi bi-trash3"></i> Delete
                                    </a>
                                </div>
                            </td>
                        </tr>
                        
                        {{-- User Row 5 --}}
                        <tr style="border-bottom: 1px solid #EFEBE9;">
                            <td class="py-3 px-4">
                                <span class="fw-semibold" style="color: #6D4C41;">5</span>
                            </td>
                            <td class="py-3">
                                <div class="d-flex align-items-center gap-2">
                                    <div style="width: 35px; height: 35px; background: #EFEBE9; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                        <i class="bi bi-person-fill" style="color: #C8925A;"></i>
                                    </div>
                                    <span class="fw-semibold" style="color: #6D4C41;">Mike Fernandez</span>
                                </div>
                            </td>
                            <td class="py-3" style="color: #A1887F;">mike@example.com</td>
                            <td class="py-3">
                                <span class="badge rounded-pill px-3 py-1" style="background: #EFEBE9; color: #6D4C41;">Staff</span>
                            </td>
                            <td class="py-3">
                                <span class="badge rounded-pill px-3 py-1" style="background: #A5D6A7; color: #2E5E2E;">
                                    <i class="bi bi-check-circle-fill me-1" style="font-size: 10px;"></i> Active
                                </span>
                            </td>
                            <td class="py-3" style="color: #A1887F;">May 01, 2024</td>
                            <td class="py-3">
                                <div class="d-flex gap-2">
                                    <a href="#" class="btn btn-sm rounded-pill px-3" style="background: #EFEBE9; color: #C8925A; transition: all 0.3s ease;"
                                       onmouseover="this.style.background='#C8925A'; this.style.color='white'"
                                       onmouseout="this.style.background='#EFEBE9'; this.style.color='#C8925A'">
                                        <i class="bi bi-pencil"></i> Edit
                                    </a>
                                    <a href="#" class="btn btn-sm rounded-pill px-3" style="background: #ffe5e5; color: #B85042; transition: all 0.3s ease;"
                                       onmouseover="this.style.background='#B85042'; this.style.color='white'"
                                       onmouseout="this.style.background='#ffe5e5'; this.style.color='#B85042'">
                                        <i class="bi bi-trash3"></i> Delete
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
                    <small style="color: #A1887F;">Showing 1 to 5 of 350 users</small>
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
    /* Table hover effect */
    .table tbody tr:hover {
        background: #FAFAFA;
    }
    
    /* Smooth transitions */
    .btn, .page-link, .form-control {
        transition: all 0.3s ease;
    }
    
    /* Focus styles */
    .form-control:focus {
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
    
    /* Responsive */
    @media (max-width: 768px) {
        .admin-users {
            padding: 20px 0;
        }
        
        .container-fluid {
            padding-left: 16px !important;
            padding-right: 16px !important;
        }
        
        .table thead {
            display: none;
        }
        
        .table tbody tr {
            display: block;
            margin-bottom: 1rem;
            border: 1px solid #EFEBE9;
            border-radius: 16px;
            padding: 1rem;
        }
        
        .table tbody td {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 8px 0;
            border: none;
        }
        
        .table tbody td:before {
            content: attr(data-label);
            font-weight: 600;
            color: #6D4C41;
            margin-right: 1rem;
        }
    }
</style>
@endpush