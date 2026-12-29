@extends('layout.app')
@section('title'){{ 'Products' }}@endsection

@push('styles')
<style>
.cursor-pointer {
    cursor: pointer;
}
.filter-section {
    background-color: #f8f9fa;
    border-radius: 8px;
    padding: 20px;
    margin-bottom: 20px;
}
.filter-section .form-label {
    font-weight: 600;
    color: #495057;
    margin-bottom: 5px;
}
.results-summary {
    background-color: #e9ecef;
    padding: 10px 15px;
    border-radius: 5px;
    margin-bottom: 15px;
}
.badge {
    font-size: 0.75em;
}
.table th {
    background-color: #343a40 !important;
    color: white !important;
    font-weight: 600;
}
.collapse-row {
    background-color: #f8f9fa;
}
/* Ensure FontAwesome icons display properly */
.fa {
    font-family: FontAwesome !important;
    display: inline-block;
    font-style: normal;
    font-weight: normal;
    line-height: 1;
    -webkit-font-smoothing: antialiased;
    -moz-osx-font-smoothing: grayscale;
}
/* Fallback for missing icons */
.btn .fa:before {
    margin-right: 5px;
}
</style>
@endpush

@section('admins')
<div class="row">
    <div class="col-md-12">
        <div class="card card-orange-outline">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4>Product List</h4>
                <div>
                    <a href="{{ route('product.add') }}" class="btn btn-sm btn-primary">+ Add Product</a>
                </div>
            </div>

            <!-- Filters Section -->
            <div class="card-body">
                <div class="filter-section">
                    <h6 class="mb-3"><i class="fa fa-filter"></i> Filter Products</h6>
                    <form method="GET" action="{{ route('products') }}">
                        <div class="row g-3">
                            <!-- Search -->
                            <div class="col-md-3">
                                <label class="form-label">Search</label>
                                <input type="text" name="search" class="form-control" placeholder="Search products..." value="{{ request('search') }}">
                            </div>
                            
                            <!-- Category Filter -->
                            <div class="col-md-2">
                                <label class="form-label">Category</label>
                                <select name="category_id" class="form-select" id="categoryFilter">
                                    <option value="">All Categories</option>
                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>
                                            {{ $category->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            
                            <!-- Subcategory Filter -->
                            <div class="col-md-2">
                                <label class="form-label">Subcategory</label>
                                <select name="subcategory_id" class="form-select" id="subcategoryFilter">
                                    <option value="">All Subcategories</option>
                                    @foreach($subcategories as $subcategory)
                                        <option value="{{ $subcategory->id }}" 
                                                data-category="{{ $subcategory->category_id }}"
                                                {{ request('subcategory_id') == $subcategory->id ? 'selected' : '' }}
                                                style="{{ request('category_id') && request('category_id') != $subcategory->category_id ? 'display:none;' : '' }}">
                                            {{ $subcategory->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Sub Sub Category Filter -->
                            <div class="col-md-2">
                                <label class="form-label">Sub Sub Category</label>
                                <select name="subsubcategory_id" class="form-select" id="subSubcategoryFilter">
                                    <option value="">All Sub Sub Categories</option>
                                    @foreach($subSubcategories as $subSub)
                                        <option value="{{ $subSub->id }}"
                                                data-subcategory="{{ $subSub->subcategory_id }}"
                                                {{ request('subsubcategory_id') == $subSub->id ? 'selected' : '' }}
                                                style="{{ request('subcategory_id') && request('subcategory_id') != $subSub->subcategory_id ? 'display:none;' : '' }}">
                                            {{ $subSub->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            
                            <!-- Brand Filter -->
                            <div class="col-md-2">
                                <label class="form-label">Brand</label>
                                <select name="brand_id" class="form-select">
                                    <option value="">All Brands</option>
                                    @foreach($brands as $brand)
                                        <option value="{{ $brand->id }}" {{ request('brand_id') == $brand->id ? 'selected' : '' }}>
                                            {{ $brand->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            
                            <!-- Product Type Filter -->
                            <div class="col-md-2">
                                <label class="form-label">Type</label>
                                <select name="type" class="form-select">
                                    <option value="">All Types</option>
                                    @foreach($productTypes as $type)
                                        <option value="{{ $type }}" {{ request('type') == $type ? 'selected' : '' }}>
                                            {{ ucfirst(str_replace('_', ' ', $type)) }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        
                        <div class="row g-3 mt-2">
                            <!-- Price Range -->
                            <div class="col-md-2">
                                <label class="form-label">Min Price</label>
                                <input type="number" name="price_min" class="form-control" placeholder="0" value="{{ request('price_min') }}" step="0.01">
                            </div>
                            
                            <div class="col-md-2">
                                <label class="form-label">Max Price</label>
                                <input type="number" name="price_max" class="form-control" placeholder="10000" value="{{ request('price_max') }}" step="0.01">
                            </div>
                            
                            <!-- Status Filter -->
                            <div class="col-md-2">
                                <label class="form-label">Status</label>
                                <select name="status" class="form-select">
                                    <option value="">All Status</option>
                                    <option value="1" {{ request('status') == '1' ? 'selected' : '' }}>Active</option>
                                    <option value="0" {{ request('status') == '0' ? 'selected' : '' }}>Inactive</option>
                                </select>
                            </div>
                            
                            <!-- Sort Options -->
                            <div class="col-md-2">
                                <label class="form-label">Sort By</label>
                                <select name="sort_by" class="form-select">
                                    <option value="created_at" {{ request('sort_by') == 'created_at' ? 'selected' : '' }}>Date Created</option>
                                    <option value="name" {{ request('sort_by') == 'name' ? 'selected' : '' }}>Name</option>
                                    <option value="price" {{ request('sort_by') == 'price' ? 'selected' : '' }}>Price</option>
                                    <option value="discount_price" {{ request('sort_by') == 'discount_price' ? 'selected' : '' }}>Discount Price</option>
                                </select>
                            </div>
                            
                            <div class="col-md-2">
                                <label class="form-label">Order</label>
                                <select name="sort_order" class="form-select">
                                    <option value="desc" {{ request('sort_order') == 'desc' ? 'selected' : '' }}>Descending</option>
                                    <option value="asc" {{ request('sort_order') == 'asc' ? 'selected' : '' }}>Ascending</option>
                                </select>
                            </div>
                            
                            <!-- Filter Actions -->
                            <div class="col-md-2 d-flex align-items-end">
                                <button type="submit" class="btn btn-primary me-2">
                                    <i class="fa fa-search"></i> Filter
                                </button>
                                <a href="{{ route('products') }}" class="btn btn-secondary">
                                    <i class="fa fa-times"></i> Clear
                                </a>
                            </div>
                        </div>
                    </form>
                </div>
                
                <!-- Results Summary -->
                <div class="results-summary">
                    <small class="text-muted">
                        <i class="fa fa-info-circle"></i>
                        Showing <strong>{{ $products->count() }}</strong> products
                        @if(request()->hasAny(['search', 'category_id', 'subcategory_id', 'subsubcategory_id', 'brand_id', 'type', 'status', 'price_min', 'price_max']))
                            <span class="badge bg-info">Filtered</span>
                        @endif
                    </small>
                </div>
            </div>

            <div class="card-body table-responsive">
                <table class="table table-bordered table-striped">
                    <thead class="table-dark">
                        <tr>
                            <th>SR</th>
                            <th>Name</th>
                            <th>Category</th>
                            <th>Sub Sub Category</th>
                            <th>Brand</th>
                            <th>Type</th>
                            <th>Price</th>
                            <th>Discount Price</th>
                            <th>Customizable</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                    @forelse($products as $key => $product)
                        {{-- Main product row (clickable to toggle collapse) --}}
                        <tr>
                            <td data-bs-toggle="collapse" data-bs-target="#collapse{{ $product->id }}" class="cursor-pointer">{{ $key + 1 }}</td>
                            <td data-bs-toggle="collapse" data-bs-target="#collapse{{ $product->id }}" class="cursor-pointer">{{ $product->name }}</td>
                            <td data-bs-toggle="collapse" data-bs-target="#collapse{{ $product->id }}" class="cursor-pointer">{{ $product->category->name ?? 'N/A' }}</td>
                            <td data-bs-toggle="collapse" data-bs-target="#collapse{{ $product->id }}" class="cursor-pointer">{{ $product->subSubcategory->name ?? 'N/A' }}</td>
                            <td data-bs-toggle="collapse" data-bs-target="#collapse{{ $product->id }}" class="cursor-pointer">{{ $product->brand->name ?? 'N/A' }}</td>
                            <td data-bs-toggle="collapse" data-bs-target="#collapse{{ $product->id }}" class="cursor-pointer">{{ ucfirst(str_replace('_', ' ', $product->type)) }}</td>
                            <td data-bs-toggle="collapse" data-bs-target="#collapse{{ $product->id }}" class="cursor-pointer">₹{{ number_format($product->price, 2) }}</td>
                            <td data-bs-toggle="collapse" data-bs-target="#collapse{{ $product->id }}" class="cursor-pointer">₹{{ number_format($product->discount_price ?? 0, 2) }}</td>
                            <td data-bs-toggle="collapse" data-bs-target="#collapse{{ $product->id }}" class="cursor-pointer">
                                @if($product->customizable == 'yes')
                                    <span class="badge bg-info">Yes</span>
                                @else
                                    <span class="badge bg-secondary">No</span>
                                @endif
                            </td>
                            <td>
                                @if($product->status)
                                    <span class="badge bg-success">Active</span>
                                @else
                                    <span class="badge bg-danger">Inactive</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('product.edit', $product->id) }}" title="Edit Product" class="me-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="rgba(0,0,0,1)" viewBox="0 0 24 24">
                                        <path d="M16.7574 2.99678L9.29145 10.4627L9.29886 14.7099L13.537 14.7024L21 7.23943V19.9968C21 20.5491 20.5523 20.9968 20 20.9968H4C3.44772 20.9968 3 20.5491 3 19.9968V3.99678C3 3.4445 3.44772 2.99678 4 2.99678H16.7574ZM20.4853 2.09729L21.8995 3.5115L12.7071 12.7039L11.2954 12.7064L11.2929 11.2897L20.4853 2.09729Z"></path>
                                    </svg>
                                </a>
                                
                                @if($product->customizable == 'yes')
                                    <a href="{{ route('product.configuration', $product->id) }}" title="Configure Printable Areas" class="me-2">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="rgba(255,107,53,1)" viewBox="0 0 24 24">
                                            <path d="M12 1L21.5 6.5V17.5L12 23L2.5 17.5V6.5L12 1ZM12 3.311L4.5 7.65311V16.3469L12 20.689L19.5 16.3469V7.65311L12 3.311ZM12 16C9.79086 16 8 14.2091 8 12C8 9.79086 9.79086 8 12 8C14.2091 8 16 9.79086 16 12C16 14.2091 14.2091 16 12 16ZM12 14C13.1046 14 14 13.1046 14 12C14 10.8954 13.1046 10 12 10C10.8954 10 10 10.8954 10 12C10 13.1046 10.8954 14 12 14Z"></path>
                                        </svg>
                                    </a>
                                    
                                    @if($product->variations->first() && $product->variations->first()->images->first())
                                        <a href="{{ route('mockup.preview', [$product->id, $product->variations->first()->images->first()->id]) }}" title="Design Mockup" class="me-2">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="rgba(40,167,69,1)" viewBox="0 0 24 24">
                                                <path d="M5 15L9 11L13 15H5ZM6 7C6.55228 7 7 6.55228 7 6C7 5.44772 6.55228 5 6 5C5.44772 5 5 5.44772 5 6C5 6.55228 5.44772 7 6 7ZM3 3H21C21.5523 3 22 3.44772 22 4V20C22 20.5523 21.5523 21 21 21H3C2.44772 21 2 20.5523 2 20V4C2 3.44772 2.44772 3 3 3ZM4 5V19H20V5H4ZM15.5 10C16.3284 10 17 9.32843 17 8.5C17 7.67157 16.3284 7 15.5 7C14.6716 7 14 7.67157 14 8.5C14 9.32843 14.6716 10 15.5 10Z"></path>
                                            </svg>
                                        </a>
                                    @endif
                                @endif
                                
                                <a href="{{ route('productas.delete', $product->id) }}" 
                                   onclick="return confirm('Are you sure you want to delete this product?')" title="Delete">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="16" height="16" fill="rgba(243,25,25,1)">
                                        <path d="M4 8H20V21C20 21.5523 19.5523 22 19 22H5C4.44772 22 4 21.5523 4 21V8ZM7 5V3C7 2.44772 7.44772 2 8 2H16C16.5523 2 17 2.44772 17 3V5H22V7H2V5H7ZM9 4V5H15V4H9ZM9 12V18H11V12H9ZM13 12V18H15V12H13Z"></path>
                                    </svg>
                                </a>
                            </td>
                        </tr>
                
                        {{-- Collapsible details row (unique id per product) --}}
                        <tr id="collapse{{ $product->id }}" class="collapse collapse-row">
                            <td colspan="11">
                                <div class="p-3">
                                    <strong><i class="fa fa-list"></i> Product Variations:</strong>
                    
                                    @if($product->variations && $product->variations->count())
                                        <table class="table table-sm table-bordered mt-2">
                                            <thead class="table-light">
                                                <tr>
                                                    <th>Size</th>
                                                    <th>Color</th>
                                                    <th>MRP</th>
                                                    <th>Product Image</th>
                                                    <th>Actions</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($product->variations as $variation)
                                                    <tr>
                                                        {{-- Sizes --}}
                                                        <td>
                                                            @if(!empty($variation->size_id))
                                                                @php
                                                                    // size_id stored as "3,4,5" possibly
                                                                    $sizeIds = is_array($variation->size_id) ? $variation->size_id : explode(',', (string)$variation->size_id);
                                                                @endphp
                    
                                                                @foreach($sizeIds as $sid)
                                                                    @php $sid = trim($sid); @endphp
                                                                    @if(isset($sizes) && isset($sizes[$sid]))
                                                                        <span class="badge bg-primary me-1">{{ $sizes[$sid] }}</span>
                                                                    @else
                                                                        {{-- fallback: try to fetch name (less optimal) --}}
                                                                        <span class="badge bg-secondary me-1">{{ \App\Models\Size::find($sid)->name ?? ('ID:'.$sid) }}</span>
                                                                    @endif
                                                                @endforeach
                                                            @else
                                                                -
                                                            @endif
                                                        </td>
                    
                                                        {{-- Color --}}
                                                        <td>
                                                            @if($variation->color)
                                                                <span class="badge" style="background-color: {{ $variation->color->hex_code ?? '#6c757d' }}; color: white;">
                                                                    {{ $variation->color->name }}
                                                                </span>
                                                            @else
                                                                -
                                                            @endif
                                                        </td>
                    
                                                        {{-- MRP --}}
                                                        <td>{{ $variation->mrp ? '₹'.number_format($variation->mrp, 2) : '-' }}</td>
                    
                                                        {{-- Product Images from product_images table --}}
                                                        <td>
                                                            @if($variation->images && $variation->images->count() > 0)
                                                                <div style="display: flex; gap: 5px; flex-wrap: wrap;">
                                                                    @foreach($variation->images as $img)
                                                                        <x-product-image-with-areas :image="$img" :width="50" :height="50" />
                                                                    @endforeach
                                                                </div>
                                                                <small class="text-muted d-block mt-1">{{ $variation->images->count() }} image(s)</small>
                                                            @else
                                                                <span class="text-muted">No images</span>
                                                            @endif
                                                        </td>
                                                        
                                                        {{-- Actions --}}
                                                        <td>
                                                            @if($product->customizable == 'yes' && $variation->images && $variation->images->count() > 0)
                                                                @foreach($variation->images as $img)
                                                                    @if($img->printable_areas)
                                                                        <a href="{{ route('mockup.editor', [$product->id, $variation->id, $img->id]) }}" 
                                                                           title="Design Mockup for {{ $variation->color->name ?? 'Color' }}" 
                                                                           class="btn btn-sm btn-success me-1 mb-1">
                                                                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="currentColor" viewBox="0 0 24 24">
                                                                                <path d="M5 15L9 11L13 15H5ZM6 7C6.55228 7 7 6.55228 7 6C7 5.44772 6.55228 5 6 5C5.44772 5 5 5.44772 5 6C5 6.55228 5.44772 7 6 7ZM3 3H21C21.5523 3 22 3.44772 22 4V20C22 20.5523 21.5523 21 21 21H3C2.44772 21 2 20.5523 2 20V4C2 3.44772 2.44772 3 3 3ZM4 5V19H20V5H4ZM15.5 10C16.3284 10 17 9.32843 17 8.5C17 7.67157 16.3284 7 15.5 7C14.6716 7 14 7.67157 14 8.5C14 9.32843 14.6716 10 15.5 10Z"></path>
                                                                            </svg>
                                                                            Design
                                                                        </a>
                                                                    @endif
                                                                @endforeach
                                                            @else
                                                                <span class="text-muted">-</span>
                                                            @endif
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    @else
                                        <div class="text-muted mt-2">
                                            <i class="fa fa-exclamation-circle"></i> No variations found for this product.
                                        </div>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="11" class="text-center text-muted py-4">
                                <i class="fa fa-box fa-2x mb-2"></i><br>
                                No products found matching your criteria.
                            </td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>

            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Category-Subcategory filter dependency
    const categoryFilter = document.getElementById('categoryFilter');
    const subcategoryFilter = document.getElementById('subcategoryFilter');
    const subSubcategoryFilter = document.getElementById('subSubcategoryFilter');
    
    categoryFilter.addEventListener('change', function() {
        const selectedCategory = this.value;
        const subcategoryOptions = subcategoryFilter.querySelectorAll('option');
        
        subcategoryOptions.forEach(option => {
            if (option.value === '') {
                option.style.display = 'block';
                return;
            }
            
            const optionCategory = option.getAttribute('data-category');
            if (!selectedCategory || optionCategory === selectedCategory) {
                option.style.display = 'block';
            } else {
                option.style.display = 'none';
            }
        });
        
        // Reset subcategory selection if current selection is not valid
        const currentSubcategory = subcategoryFilter.value;
        if (currentSubcategory) {
            const currentOption = subcategoryFilter.querySelector(`option[value="${currentSubcategory}"]`);
            if (currentOption && currentOption.style.display === 'none') {
                subcategoryFilter.value = '';
            }
        }
    });
    
    // Trigger on page load to handle pre-selected values
    categoryFilter.dispatchEvent(new Event('change'));

    if (subcategoryFilter && subSubcategoryFilter) {
        const updateSubSubcategoryOptions = () => {
            const selectedSubcategory = subcategoryFilter.value;
            const options = subSubcategoryFilter.querySelectorAll('option');

            options.forEach(option => {
                if (option.value === '') {
                    option.style.display = '';
                    return;
                }

                const parentSubId = option.getAttribute('data-subcategory');
                if (!selectedSubcategory || selectedSubcategory === parentSubId) {
                    option.style.display = '';
                } else {
                    option.style.display = 'none';
                }
            });

            const current = subSubcategoryFilter.value;
            if (current) {
                const currentOpt = subSubcategoryFilter.querySelector(`option[value="${current}"]`);
                if (currentOpt && currentOpt.style.display === 'none') {
                    subSubcategoryFilter.value = '';
                }
            }
        };

        subcategoryFilter.addEventListener('change', updateSubSubcategoryOptions);
        updateSubSubcategoryOptions();
    }
});
</script>

<script>
// Show image areas popover for product list
function showImageAreasPopover(element, printableAreas, imageUrl) {
    // Create popover content
    let areasInfo = '';
    printableAreas.forEach((area, index) => {
        areasInfo += `<div><strong>Area ${index + 1}:</strong> ${area.width || 0}×${area.height || 0}px at (${area.x || 0}, ${area.y || 0})</div>`;
    });
    
    const content = `
        <div style="max-width: 300px;">
            <div style="text-align: center; margin-bottom: 10px;">
                <img src="${imageUrl}" style="max-width: 200px; height: auto; border-radius: 4px;">
            </div>
            <div style="font-size: 12px;">
                <strong>${printableAreas.length} Printable Area(s):</strong><br>
                ${areasInfo}
            </div>
        </div>
    `;
    
    // Remove existing popovers
    $('.popover').remove();
    
    // Create and show popover
    $(element).popover({
        html: true,
        content: content,
        placement: 'top',
        trigger: 'manual',
        container: 'body'
    }).popover('show');
    
    // Hide popover after 3 seconds or on click elsewhere
    setTimeout(() => {
        $(element).popover('hide');
    }, 3000);
    
    $(document).one('click', function(e) {
        if (!$(e.target).closest(element).length) {
            $(element).popover('hide');
        }
    });
}
</script>

@endsection