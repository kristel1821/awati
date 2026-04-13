@extends('layouts.admin')

@section('content')

<div class="admin-products" style="background: linear-gradient(135deg, #FAFAFA 0%, #EFEBE9 100%); min-height: 100vh; padding: 30px 0;">
    <div class="container-fluid px-4">
        
        {{-- Search and Filter Bar --}}
        <div >
            <div class="card-body p-3">
                <div class="row g-3 align-items-center">
                    <div class="col-md-5">
                        <div class="position-relative">
                            <i class="bi bi-search position-absolute start-0 top-50 translate-middle-y ms-3" style="color: #C8925A;"></i>
                            <input type="text" class="form-control rounded-pill ps-5" 
                                   placeholder="Search products by name, category..." 
                                   style="border: 2px solid #EFEBE9; padding: 10px 15px;">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <select class="form-select rounded-pill" style="border: 2px solid #EFEBE9;">
                            <option>All Categories</option>
                            <option>Woven Baskets</option>
                            <option>Bamboo Crafts</option>
                            <option>Abaca Products</option>
                            <option>Rattan Items</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <select class="form-select rounded-pill" style="border: 2px solid #EFEBE9;">
                            <option>All Stock</option>
                            <option>In Stock</option>
                            <option>Low Stock</option>
                            <option>Out of Stock</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <button class="btn w-100 rounded-pill" style="background: #EFEBE9; color: #6D4C41;">
                            <i class="bi bi-funnel me-1"></i> Filter
                        </button>
                    </div>
                </div>
            </div>
        </div>
         {{-- Header with Add Button --}}
        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
            <div>
                <h4 style="color: #6D4C41; font-weight: 600; margin: 0;">
                    <i class="bi bi-box-seam me-2" style="color: #C8925A;"></i>
                    Product Inventory
                </h4>
                <small style="color: #A1887F;">Total products: 24</small>
            </div>
            <button type="button" class="btn btn-danger rounded-pill px-4 py-2 fw-semibold" data-bs-toggle="modal" data-bs-target="#addProductModal">
                <i class="bi bi-plus-lg me-2"></i> Add New Product
            </button>
        </div>

       <!-- Add Product Modal -->
<div class="modal fade" id="addProductModal" tabindex="-1" aria-labelledby="addProductModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius: 24px; overflow: hidden; border: none;">
            <div class="modal-header" style="background: linear-gradient(135deg, #6D4C41 0%, #4a3227 100%); border: none; padding: 20px 25px;">
                <h5 class="modal-title" id="addProductModalLabel" style="color: white; font-weight: 700;">
                    <i class="bi bi-plus-circle me-2" style="color: #C8925A;"></i>
                    Add New Product
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" style="background: #FAFAFA; padding: 25px;">
                <form>
                    <div class="mb-4">
                        <label for="productName" class="form-label fw-semibold" style="color: #6D4C41; margin-bottom: 8px;">
                            <i class="bi bi-tag me-1" style="color: #C8925A;"></i> Product Name
                        </label>
                        <input type="text" class="form-control rounded-pill" id="productName" placeholder="Enter product name" 
                               style="border: 2px solid #EFEBE9; padding: 12px 20px; transition: all 0.3s ease;">
                    </div>
                    <div class="mb-4">
                        <label for="productCategory" class="form-label fw-semibold" style="color: #6D4C41; margin-bottom: 8px;">
                            <i class="bi bi-folder me-1" style="color: #C8925A;"></i> Category
                        </label>
                        <select class="form-select rounded-pill" id="productCategory" 
                                style="border: 2px solid #EFEBE9; padding: 12px 20px; color: #6D4C41;">
                            <option selected>Select category</option>
                            <option value="1">Woven Baskets</option>
                            <option value="2">Bamboo Crafts</option>
                            <option value="3">Abaca Products</option>
                            <option value="4">Rattan Items</option>
                        </select>
                    </div>
                    <div class="mb-4">
                        <label for="productPrice" class="form-label fw-semibold" style="color: #6D4C41; margin-bottom: 8px;">
                            <i class="bi bi-currency-peso me-1" style="color: #C8925A;"></i> Price
                        </label>
                        <input type="number" class="form-control rounded-pill" id="productPrice" placeholder="Enter product price" 
                               style="border: 2px solid #EFEBE9; padding: 12px 20px; transition: all 0.3s ease;">
                    </div>
                    <div class="mb-4">
                        <label for="productStock" class="form-label fw-semibold" style="color: #6D4C41; margin-bottom: 8px;">
                            <i class="bi bi-box-seam me-1" style="color: #C8925A;"></i> Stock Quantity
                        </label>
                        <input type="number" class="form-control rounded-pill" id="productStock" placeholder="Enter stock quantity" 
                               style="border: 2px solid #EFEBE9; padding: 12px 20px; transition: all 0.3s ease;">
                    </div>
                    <div class="mb-3">
                        <label for="productImage" class="form-label fw-semibold" style="color: #6D4C41; margin-bottom: 8px;">
                            <i class="bi bi-image me-1" style="color: #C8925A;"></i> Product Image
                        </label>
                        <input type="file" class="form-control" id="productImage" 
                               style="border: 2px solid #EFEBE9; border-radius: 50px; padding: 10px 20px; transition: all 0.3s ease;">
                    </div>
                </form>
            </div>
            <div class="modal-footer" style="background: #FAFAFA; border-top: 1px solid #EFEBE9; padding: 20px 25px;">
                <button type="button" class="btn rounded-pill px-4 py-2 fw-semibold" data-bs-dismiss="modal" 
                        style="background: #EFEBE9; color: #6D4C41; transition: all 0.3s ease;"
                        onmouseover="this.style.background='#D7CCC8'"
                        onmouseout="this.style.background='#EFEBE9'">
                    <i class="bi bi-x-lg me-1"></i> Close
                </button>
                <button type="button" class="btn rounded-pill px-4 py-2 fw-semibold" 
                        style="background: #B85042; color: white; transition: all 0.3s ease;"
                        onmouseover="this.style.background='#6D4C41'; this.style.transform='translateY(-1px)'"
                        onmouseout="this.style.background='#B85042'; this.style.transform='translateY(0)'">
                    <i class="bi bi-check-lg me-1"></i> Save Product
                </button>
            </div>
        </div>
    </div>
</div>
        
        {{-- Products Table --}}
        <div class=" shadow-lg" style="background: white;">
            <div class="table-responsive">
                <table class="table mb-0" style="margin: 0;">
                    <thead class="table-light">
                        <tr>
                            <th title="Product ID">#</th>
                            <th title="Product Image">Image</th>
                            <th title="Name of the Product">Product Name</th>
                            <th title="Category of the Product">Category</th>
                            <th title="Price of the Product">Price</th>
                            <th title="Available Stock">Stock Status</th>
                            <th title="Number of Items in Stock">Stock Quantity</th>
                            <th title="Actions to Edit or Delete">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        {{-- Product Row 1 --}}
                        <tr style="border-bottom: 1px solid #EFEBE9;">
                            <td class="py-3 px-4">
                                <span class="fw-semibold" style="color: #6D4C41;">1</span>
                            </td>
                            <td class="py-3">
                                <div style="width: 50px; height: 50px; background: #EFEBE9; border-radius: 12px; overflow: hidden;">
                                    <img src="https://via.placeholder.com/50x50/D7CCC8/6D4C41?text=Product" alt="Product" style="width: 100%; height: 100%; object-fit: cover;">
                                </div>
                            </td>
                            <td class="py-3">
                                <span class="fw-semibold" style="color: #6D4C41;">Handwoven Mangyan Basket</span>
                                <small class="d-block" style="color: #A1887F;">SKU: MNG-001</small>
                            </td>
                            <td class="py-3" style="color: #A1887F;">Woven Baskets</td>
                            <td class="py-3" style="color: #B85042; font-weight: 700;">₱453</td>
                            <td class="py-3">
                                <span class="badge rounded-pill px-3 py-1" style="background: #A5D6A7; color: #2E5E2E;">In Stock</span>
                            </td>
                            <td class="py-3">
                                <span class="badge rounded-pill px-3 py-1" style="background: #A5D6A7; color: #2E5E2E;">10</span>
                            </td>
                            <td class="py-3">
                                <a href="#" class="btn btn-sm btn-warning">
                                    <i class="bi bi-pencil"></i> Edit
                                </a>
                                <a href="#" class="btn btn-sm btn-danger">
                                    <i class="bi bi-trash"></i> Delete
                                </a>
                            </td>
                        </tr>
                        
                        {{-- Product Row 2 --}}
                        <tr style="border-bottom: 1px solid #EFEBE9;">
                            <td class="py-3 px-4">
                                <span class="fw-semibold" style="color: #6D4C41;">2</span>
                            </td>
                            <td class="py-3">
                                <div style="width: 50px; height: 50px; background: #EFEBE9; border-radius: 12px; overflow: hidden;">
                                    <img src="https://via.placeholder.com/50x50/EFEBE9/6D4C41?text=Product" alt="Product" style="width: 100%; height: 100%; object-fit: cover;">
                                </div>
                            </td>
                            <td class="py-3">
                                <span class="fw-semibold" style="color: #6D4C41;">Bamboo Craft Decor</span>
                                <small class="d-block" style="color: #A1887F;">SKU: MNG-002</small>
                            </td>
                            <td class="py-3" style="color: #A1887F;">Bamboo Crafts</td>
                            <td class="py-3" style="color: #B85042; font-weight: 700;">₱350</td>
                            <td class="py-3">
                                <span class="badge rounded-pill px-3 py-1" style="background: #FFE5B4; color: #C8925A;">Low Stock</span>
                            </td>
                            <td class="py-3">
                                <span class="badge rounded-pill px-3 py-1" style="background: #A5D6A7; color: #2E5E2E;">5</span>
                            </td>
                            <td class="py-3">
                                <a href="#" class="btn btn-sm btn-warning">
                                    <i class="bi bi-pencil"></i> Edit
                                </a>
                                <a href="#" class="btn btn-sm btn-danger">
                                    <i class="bi bi-trash"></i> Delete
                                </a>
                            </td>
                        </tr>
                        
                        {{-- Product Row 3 --}}
                        <tr style="border-bottom: 1px solid #EFEBE9;">
                            <td class="py-3 px-4">
                                <span class="fw-semibold" style="color: #6D4C41;">3</span>
                            </td>
                            <td class="py-3">
                                <div style="width: 50px; height: 50px; background: #EFEBE9; border-radius: 12px; overflow: hidden;">
                                    <img src="https://via.placeholder.com/50x50/D7CCC8/6D4C41?text=Product" alt="Product" style="width: 100%; height: 100%; object-fit: cover;">
                                </div>
                            </td>
                            <td class="py-3">
                                <span class="fw-semibold" style="color: #6D4C41;">Abaca Eco Bag</span>
                                <small class="d-block" style="color: #A1887F;">SKU: MNG-003</small>
                            </td>
                            <td class="py-3" style="color: #A1887F;">Abaca Products</td>
                            <td class="py-3" style="color: #B85042; font-weight: 700;">₱550</td>
                            <td class="py-3">
                                <span class="badge rounded-pill px-3 py-1" style="background: #A5D6A7; color: #2E5E2E;">In Stock</span>
                            </td>
                            <td class="py-3">
                                <span class="badge rounded-pill px-3 py-1" style="background: #A5D6A7; color: #2E5E2E;">8</span>
                            </td>
                            <td class="py-3">
                                <a href="#" class="btn btn-sm btn-warning">
                                    <i class="bi bi-pencil"></i> Edit
                                </a>
                                <a href="#" class="btn btn-sm btn-danger">
                                    <i class="bi bi-trash"></i> Delete
                                </a>
                            </td>
                        </tr>
                        
                        {{-- Product Row 4 --}}
                        <tr style="border-bottom: 1px solid #EFEBE9;">
                            <td class="py-3 px-4">
                                <span class="fw-semibold" style="color: #6D4C41;">4</span>
                            </td>
                            <td class="py-3">
                                <div style="width: 50px; height: 50px; background: #EFEBE9; border-radius: 12px; overflow: hidden;">
                                    <img src="https://via.placeholder.com/50x50/EFEBE9/6D4C41?text=Product" alt="Product" style="width: 100%; height: 100%; object-fit: cover;">
                                </div>
                            </td>
                            <td class="py-3">
                                <span class="fw-semibold" style="color: #6D4C41;">Rattan Storage Basket</span>
                                <small class="d-block" style="color: #A1887F;">SKU: MNG-004</small>
                            </td>
                            <td class="py-3" style="color: #A1887F;">Rattan Items</td>
                            <td class="py-3" style="color: #B85042; font-weight: 700;">₱680</td>
                            <td class="py-3">
                                <span class="badge rounded-pill px-3 py-1" style="background: #EFEBE9; color: #6D4C41;">Out of Stock</span>
                            </td>
                            <td class="py-3">
                                <span class="badge rounded-pill px-3 py-1" style="background: #A5D6A7; color: #2E5E2E;">2</span>
                            </td>
                            <td class="py-3">
                                <a href="#" class="btn btn-sm btn-warning">
                                    <i class="bi bi-pencil"></i> Edit
                                </a>
                                <a href="#" class="btn btn-sm btn-danger">
                                    <i class="bi bi-trash"></i> Delete
                                </a>
                            </td>
                        </tr>
                        
                        {{-- Product Row 5 --}}
                        <tr>
                            <td class="py-3 px-4">
                                <span class="fw-semibold" style="color: #6D4C41;">5</span>
                            </td>
                            <td class="py-3">
                                <div style="width: 50px; height: 50px; background: #EFEBE9; border-radius: 12px; overflow: hidden;">
                                    <img src="https://via.placeholder.com/50x50/D7CCC8/6D4C41?text=Product" alt="Product" style="width: 100%; height: 100%; object-fit: cover;">
                                </div>
                            </td>
                            <td class="py-3">
                                <span class="fw-semibold" style="color: #6D4C41;">Nito Wine Basket</span>
                                <small class="d-block" style="color: #A1887F;">SKU: MNG-005</small>
                            </td>
                            <td class="py-3" style="color: #A1887F;">Woven Baskets</td>
                            <td class="py-3" style="color: #B85042; font-weight: 700;">₱890</td>
                            <td class="py-3">
                                <span class="badge rounded-pill px-3 py-1" style="background: #A5D6A7; color: #2E5E2E;">In Stock</span>
                            </td>
                            <td class="py-3">
                                <span class="badge rounded-pill px-3 py-1" style="background: #A5D6A7; color: #2E5E2E;">3</span>
                            </td>
                            <td class="py-3">
                                <a href="#" class="btn btn-sm btn-warning">
                                    <i class="bi bi-pencil"></i> Edit
                                </a>
                                <a href="#" class="btn btn-sm btn-danger">
                                    <i class="bi bi-trash"></i> Delete
                                </a>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            
            {{-- Pagination --}}
            <div class="card-footer border-0 py-3 px-4" style="background: #FAFAFA;">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                    <small style="color: #A1887F;">Showing 1 to 5 of 24 products</small>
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
    .btn, .page-link {
        transition: all 0.3s ease;
    }
    
    /* Focus styles */
    .form-control:focus, .form-select:focus {
        border-color: #C8925A !important;
        box-shadow: 0 0 0 3px rgba(200, 146, 90, 0.15) !important;
        outline: none;
    }
    
    /* Responsive */
    @media (max-width: 768px) {
        .admin-products {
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