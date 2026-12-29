@extends('layout.app')

@section('title')
    {{ isset($editData) ? 'Edit Product' : 'Add Product' }}
@endsection

@section('admins')
<div class="row">
    <div class="col-md-12">
        <!-- Header -->
        <div class="card card-orange-outline mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="mb-0">
                    <i class="fa fa-{{ isset($editData) ? 'edit' : 'plus-circle' }} me-2"></i>
                    {{ isset($editData) ? 'Edit Product' : 'Add Product' }}
                </h4>
                <div>
                    <a href="{{ route('products') }}" class="btn btn-secondary btn-sm">
                        <i class="fa fa-list me-1"></i>Product List
                    </a>
                </div>
            </div>
        </div>

        <!-- Main Form -->
        <form action="{{ route('product.add', $editData->id ?? '') }}" method="POST" enctype="multipart/form-data" id="productForm">
            @csrf

            @if ($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <h5 class="alert-heading"><i class="fa fa-exclamation-circle me-2"></i>Validation Errors</h5>
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
            
            <!-- Basic Information -->
            <div class="card card-orange-outline mb-4">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fa fa-info-circle me-2"></i>Product Information
                    </h5>
                </div>
                <div class="card-body row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label required">Product Name</label>
                        <input type="text" name="name" class="form-control" 
                               value="{{ old('name', $editData->name ?? '') }}" 
                               placeholder="e.g. Premium Cotton T-Shirt" required>
                        <small class="text-muted">Enter a descriptive product name that customers will see</small>
                        @error('name') <div class="text-danger mt-1">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-3 mb-3">
                        <label class="form-label required">Category</label>
                        <select name="category_id" id="category_id" class="form-control" required>
                            <option value="">Select Category</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}" 
                                    {{ old('category_id', $editData->category_id ?? '') == $cat->id ? 'selected' : '' }}>
                                    {{ $cat->name }}
                                </option>
                            @endforeach
                        </select>
                        <small class="text-muted">Choose the main product category</small>
                        @error('category_id') <div class="text-danger mt-1">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-3 mb-3">
                        <label class="form-label">Subcategory</label>
                        <select name="subcategory_id" id="subcategory_id" class="form-control">
                            <option value="">Select Subcategory</option>
                            @if(isset($editData) && $editData->subcategory_id)
                                @foreach($subcategories as $subcat)
                                    @if($subcat->category_id == ($editData->category_id ?? ''))
                                        <option value="{{ $subcat->id }}" 
                                            {{ old('subcategory_id', $editData->subcategory_id) == $subcat->id ? 'selected' : '' }}>
                                            {{ $subcat->name }}
                                        </option>
                                    @endif
                                @endforeach
                            @endif
                        </select>
                        <small class="text-muted">Optional: Select a subcategory for better organization</small>
                        @error('subcategory_id') <div class="text-danger mt-1">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-3 mb-3">
                        <label class="form-label">Subcategory (Level 3)</label>
                        <select name="subsubcategory_id" id="subsubcategory_id" class="form-control">
                            <option value="">Select Subcategory</option>
                        </select>
                        <small class="text-muted">Optional: Select a deeper subcategory (e.g. iPhone 11)</small>
                        @error('subsubcategory_id') <div class="text-danger mt-1">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label">Brand</label>
                        <select name="brand_id" class="form-control">
                            <option value="">Select Brand</option>
                            @foreach($brands as $brand)
                                <option value="{{ $brand->id }}" 
                                    {{ old('brand_id', $editData->brand_id ?? '') == $brand->id ? 'selected' : '' }}>
                                    {{ $brand->name }}
                                </option>
                            @endforeach
                        </select>
                        <small class="text-muted">Select the brand or leave empty if not applicable</small>
                        @error('brand_id') <div class="text-danger mt-1">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label required">Product Type</label>
                        <select name="type" id="product_type" class="form-control" required>
                            <option value="">Select Product Type</option>
                            <option value="t_shirt" {{ old('type', $editData->type ?? '') == 't_shirt' ? 'selected' : '' }}>T-Shirt</option>
                            <option value="shirt" {{ old('type', $editData->type ?? '') == 'shirt' ? 'selected' : '' }}>Shirt</option>
                            <option value="hoodie" {{ old('type', $editData->type ?? '') == 'hoodie' ? 'selected' : '' }}>Hoodie</option>
                            <option value="jeans" {{ old('type', $editData->type ?? '') == 'jeans' ? 'selected' : '' }}>Jeans</option>
                            <option value="mug" {{ old('type', $editData->type ?? '') == 'mug' ? 'selected' : '' }}>Mug</option>
                            <option value="phone_case" {{ old('type', $editData->type ?? '') == 'phone_case' ? 'selected' : '' }}>Phone Case</option>
                            <option value="frame" {{ old('type', $editData->type ?? '') == 'frame' ? 'selected' : '' }}>Photo Frame</option>
                            <option value="cap" {{ old('type', $editData->type ?? '') == 'cap' ? 'selected' : '' }}>Cap</option>
                            <option value="bag" {{ old('type', $editData->type ?? '') == 'bag' ? 'selected' : '' }}>Bag</option>
                            <option value="other" {{ old('type', $editData->type ?? '') == 'other' ? 'selected' : '' }}>Other</option>
                        </select>
                        <small class="text-muted">Product type determines available sizes and variations</small>
                        @error('type') <div class="text-danger mt-1">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label required">Status</label>
                        <select name="status" class="form-control" required>
                            <option value="1" {{ old('status', $editData->status ?? '1') == 1 ? 'selected' : '' }}>Active</option>
                            <option value="0" {{ old('status', $editData->status ?? '') == 0 ? 'selected' : '' }}>Inactive</option>
                        </select>
                        <small class="text-muted">Active products are visible to customers</small>
                        @error('status') <div class="text-danger mt-1">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label required">Customizable</label>
                        <select name="customizable" class="form-control" required>
                            <option value="no" {{ old('customizable', $editData->customizable ?? 'no') == 'no' ? 'selected' : '' }}>No</option>
                            <option value="yes" {{ old('customizable', $editData->customizable ?? '') == 'yes' ? 'selected' : '' }}>Yes</option>
                        </select>
                        <small class="text-muted">Allow customers to customize this product</small>
                        @error('customizable') <div class="text-danger mt-1">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label required">Base Price (₹)</label>
                        <input type="number" name="price" class="form-control" step="0.01" min="0"
                               value="{{ old('price', $editData->price ?? '') }}" placeholder="0.00" required>
                        <small class="text-muted">Default price for this product (can be overridden per variation)</small>
                        @error('price') <div class="text-danger mt-1">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Discount Price (₹)</label>
                        <input type="number" name="discount_price" class="form-control" step="0.01" min="0"
                               value="{{ old('discount_price', $editData->discount_price ?? '') }}" placeholder="0.00">
                        <small class="text-muted">Leave empty if no discount is applicable</small>
                        @error('discount_price') <div class="text-danger mt-1">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-12 mb-3">
                        <label class="form-label">Product Description</label>
                        <textarea name="description" class="form-control" rows="4" 
                                  placeholder="Describe your product features, material, care instructions, etc.">{{ old('description', $editData->description ?? '') }}</textarea>
                        <small class="text-muted">Provide detailed information about the product for customers</small>
                        @error('description') <div class="text-danger mt-1">{{ $message }}</div> @enderror
                    </div>
                </div>
            </div>

            <!-- Product Variations -->
            <div class="card card-orange-outline mb-4">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="fa fa-palette me-2"></i>Product Variations
                    </h5>
                    <button type="button" class="btn btn-success btn-sm" onclick="addVariation()">
                        <i class="fa fa-plus me-1"></i>Add Variation
                    </button>
                </div>
                <div class="card-body">
                    <div class="alert alert-warning">
                        <i class="fa fa-lightbulb me-2"></i>
                        <strong>Important:</strong> 
                        <ol class="mb-0 mt-2">
                            <li>First, select a <strong>Product Type</strong> above to see available sizes</li>
                            <li>Then select at least <strong>one size</strong> and <strong>one color</strong> for each variation</li>
                            <li>You can add multiple variations for different color/size combinations</li>
                        </ol>
                    </div>

                    <div class="alert alert-info">
                        <i class="fa fa-info-circle me-2"></i>
                        <strong>Add Variations:</strong> Create different combinations of sizes and colors for your product. Each variation can have its own price and image.
                    </div>

                    <div id="variation-wrapper">
                        <!-- Default Variation Row -->
                        <div class="variation-card" data-variation="0">
                            <div class="row">
                                <div class="col-md-4">
                                    <label class="form-label required">Available Sizes</label>
                                    <div class="size-selection" id="size-selection-0">
                                        <div class="text-muted text-center py-3">
                                            <i class="fa fa-tshirt fa-2x mb-2"></i><br>
                                            Select product type first to see available sizes
                                        </div>
                                    </div>
                                    <small class="text-muted">Select one or more sizes for this variation</small>
                                </div>

                                <div class="col-md-2">
                                    <label class="form-label required">Color</label>
                                    <select name="color_ids[]" class="form-control" required>
                                        <option value="">Select Color</option>
                                        @foreach($colors as $color)
                                            <option value="{{ $color->id }}" data-hex="{{ $color->hex_code ?? '#000000' }}">
                                                {{ $color->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <small class="text-muted">Choose the color for this variation</small>
                                </div>
                        
                                <div class="col-md-2">
                                    <label class="form-label">MRP (₹)</label>
                                    <input type="number" name="mrp[]" class="form-control" step="0.01" min="0" placeholder="299">
                                    <small class="text-muted">Leave empty to use base price</small>
                                </div>
                        
                                <div class="col-md-4">
                                    <label class="form-label">Product Images</label>
                                    <input type="file" name="product_images[]" class="form-control" accept="image/*" multiple onchange="previewImages(this, 0)">
                                    <small class="text-muted">Upload multiple product images for this variation</small>
                                    <div id="image-preview-0" class="image-preview-container mt-2"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Submit Buttons -->
            <div class="card card-orange-outline">
                <div class="card-footer text-center">
                    <button type="submit" class="btn btn-primary btn-lg px-5">
                        <i class="fa fa-save me-2"></i>{{ isset($editData) ? 'Update Product' : 'Create Product' }}
                    </button>
                    <a href="{{ route('products') }}" class="btn btn-secondary btn-lg px-5 ms-2">
                        <i class="fa fa-times me-2"></i>Cancel
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

@section('demo')
<style>
/* Form Styling - Theme Matching */
.required::after {
    content: ' *';
    color: #dc3545;
}

.form-control:focus,
.form-select:focus {
    border-color: #ff6b35;
    box-shadow: 0 0 0 0.2rem rgba(255, 107, 53, 0.25);
}

.form-control,
.form-select {
    border-radius: 0.375rem;
    border: 1px solid #dee2e6;
}

/* Card Styling - Theme Matching */
.card-orange-outline {
    border: 1px solid #ff6b35;
    border-radius: 0.5rem;
}

.card-orange-outline .card-header {
    background: linear-gradient(135deg, #ff6b35 0%, #ff8c5a 100%);
    color: white;
    border-radius: 0.5rem 0.5rem 0 0;
    border: none;
}

.card-orange-outline .card-header h5,
.card-orange-outline .card-header h4 {
    color: white;
    margin: 0;
}

/* Variation Cards */
.variation-card {
    background: #f8f9fa;
    border: 1px solid #dee2e6;
    border-radius: 0.5rem;
    padding: 1.5rem;
    margin-bottom: 1rem;
    position: relative;
    transition: all 0.3s ease;
}

.variation-card:hover {
    box-shadow: 0 4px 12px rgba(255, 107, 53, 0.15);
    border-color: #ff6b35;
}

.size-selection {
    max-height: 200px;
    overflow-y: auto;
    border: 1px solid #dee2e6;
    padding: 1rem;
    border-radius: 0.375rem;
    background: white;
}

.form-check-input:checked {
    background-color: #ff6b35;
    border-color: #ff6b35;
}

.form-check-input:focus {
    border-color: #ff6b35;
    box-shadow: 0 0 0 0.25rem rgba(255, 107, 53, 0.25);
}

/* Buttons */
.btn-success {
    background: #28a745;
    border-color: #28a745;
}

.btn-success:hover {
    background: #218838;
    border-color: #1e7e34;
}

.btn-primary {
    background: #ff6b35;
    border-color: #ff6b35;
}

.btn-primary:hover {
    background: #e55a24;
    border-color: #e55a24;
}

.btn-secondary {
    background: #6c757d;
    border-color: #6c757d;
}

/* Image Preview */
.image-preview {
    max-width: 100px;
    max-height: 100px;
    border-radius: 0.375rem;
    margin-top: 0.5rem;
    border: 1px solid #dee2e6;
}

/* Image Preview Grid */
.image-preview-container {
    width: 100%;
}

.image-count-badge {
    margin-bottom: 1rem;
}

.image-preview-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(120px, 1fr));
    gap: 1rem;
    padding: 1rem;
    background: #f8f9fa;
    border: 1px solid #dee2e6;
    border-radius: 0.375rem;
}

.image-preview-item {
    position: relative;
    text-align: center;
    padding: 0.5rem;
    background: white;
    border: 1px solid #dee2e6;
    border-radius: 0.375rem;
    transition: all 0.3s ease;
}

.image-preview-item:hover {
    box-shadow: 0 2px 8px rgba(255, 107, 53, 0.15);
    border-color: #ff6b35;
}

.image-wrapper {
    position: relative;
    display: inline-block;
    width: 100%;
}

.image-wrapper img {
    width: 100%;
    height: 100px;
    object-fit: cover;
    border-radius: 0.375rem;
    display: block;
}

.btn-remove-image {
    position: absolute;
    top: 5px;
    right: 5px;
    background: rgba(220, 53, 69, 0.9);
    color: white;
    border: none;
    border-radius: 50%;
    width: 28px;
    height: 28px;
    padding: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: all 0.2s ease;
    font-size: 12px;
}

.btn-remove-image:hover {
    background: rgba(220, 53, 69, 1);
    transform: scale(1.1);
}

.image-name {
    display: block;
    margin-top: 0.5rem;
    font-size: 0.75rem;
    color: #6c757d;
    word-break: break-word;
    max-height: 2.4em;
    overflow: hidden;
    text-overflow: ellipsis;
}

.image-size {
    display: block;
    font-size: 0.7rem;
    color: #999;
    margin-top: 0.25rem;
}

/* Alert Styling */
.alert-info {
    background: #343a40;
    color: #ffffff;
    border: 1px solid #495057;
    border-left: 4px solid #ff6b35;
    border-radius: 0.375rem;
}

/* Animations */
.fade-in {
    animation: fadeIn 0.3s ease-in;
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(10px); }
    to { opacity: 1; transform: translateY(0); }
}

/* Responsive Design */
@media (max-width: 768px) {
    .variation-card {
        padding: 1rem;
    }
}
</style>

<script>
// Global variables
let variationCount = 1;
let allSizes = @json($sizes ?? []);

// Size options for different product types
const sizeOptions = {
    t_shirt: allSizes.filter(size => size.category === 'clothing' || !size.category),
    shirt: allSizes.filter(size => size.category === 'clothing' || !size.category),
    hoodie: allSizes.filter(size => size.category === 'clothing' || !size.category),
    jeans: allSizes.filter(size => size.category === 'clothing' || !size.category),
    mug: allSizes.filter(size => size.category === 'mug' || !size.category),
    phone_case: allSizes.filter(size => size.category === 'phone' || !size.category),
    frame: allSizes.filter(size => size.category === 'frame' || !size.category),
    cap: allSizes.filter(size => size.category === 'clothing' || !size.category),
    bag: allSizes.filter(size => size.category === 'other' || !size.category),
    other: allSizes
};

// Update sizes based on product type
function updateSizes(productType, variationIndex = 0) {
    const sizeContainer = document.getElementById(`size-selection-${variationIndex}`);
    if (!sizeContainer) return;
    
    // Preserve checked state when product type changes
    const existingCheckedSizes = [];
    const existingCheckboxes = sizeContainer.querySelectorAll('input[type="checkbox"]:checked');
    existingCheckboxes.forEach(checkbox => {
        existingCheckedSizes.push(checkbox.value);
    });
    
    sizeContainer.innerHTML = '';

    if (sizeOptions[productType] && sizeOptions[productType].length > 0) {
        sizeOptions[productType].forEach(size => {
            const isChecked = existingCheckedSizes.includes(size.id.toString());
            const checkboxDiv = document.createElement('div');
            checkboxDiv.className = 'form-check mb-1';
            checkboxDiv.innerHTML = `
                <input class="form-check-input" type="checkbox" name="size_ids[${variationIndex}][]" value="${size.id}" id="size_${size.id}_${variationIndex}" ${isChecked ? 'checked' : ''}>
                <label class="form-check-label" for="size_${size.id}_${variationIndex}">${size.name}</label>
            `;
            sizeContainer.appendChild(checkboxDiv);
        });
    } else {
        sizeContainer.innerHTML = `
            <div class="text-muted text-center py-3">
                <i class="fa fa-exclamation-triangle fa-2x mb-2"></i><br>
                No sizes available for this product type
            </div>
        `;
    }
}

// Add new variation
function addVariation() {
    const wrapper = document.getElementById('variation-wrapper');
    const currentVariationCount = wrapper.querySelectorAll('.variation-card').length;
    const productType = document.getElementById('product_type').value;
    
    const newVariation = document.createElement('div');
    newVariation.className = 'variation-card fade-in';
    newVariation.setAttribute('data-variation', currentVariationCount);
    
    newVariation.innerHTML = `
        <button type="button" class="btn btn-sm btn-outline-danger" style="position: absolute; top: 10px; right: 10px;" onclick="removeVariation(this)">
            <i class="fa fa-times"></i> Remove
        </button>
        
        <div class="row">
            <div class="col-md-4">
                <label class="form-label required">Available Sizes</label>
                <div class="size-selection" id="size-selection-${currentVariationCount}">
                    <div class="text-muted text-center py-3">
                        <i class="fa fa-tshirt fa-2x mb-2"></i><br>
                        ${productType ? 'Loading sizes...' : 'Select product type first'}
                    </div>
                </div>
                <small class="text-muted">Select one or more sizes for this variation</small>
            </div>

            <div class="col-md-2">
                <label class="form-label required">Color</label>
                <select name="color_ids[]" class="form-control" required>
                    <option value="">Select Color</option>
                    @foreach($colors as $color)
                        <option value="{{ $color->id }}" data-hex="{{ $color->hex_code ?? '#000000' }}">
                            {{ $color->name }}
                        </option>
                    @endforeach
                </select>
                <small class="text-muted">Choose the color for this variation</small>
            </div>
    
            <div class="col-md-2">
                <label class="form-label">MRP (₹)</label>
                <input type="number" name="mrp[]" class="form-control" step="0.01" min="0" placeholder="299">
                <small class="text-muted">Leave empty to use base price</small>
            </div>
    
            <div class="col-md-4">
                <label class="form-label">Product Images</label>
                <input type="file" name="product_images[]" class="form-control" accept="image/*" multiple onchange="previewImages(this, ${currentVariationCount})">
                <small class="text-muted">Upload multiple product images for this variation</small>
                <div id="image-preview-${currentVariationCount}" class="image-preview-container mt-2"></div>
            </div>
        </div>
    `;
    
    wrapper.appendChild(newVariation);
    
    // Update sizes for the new variation if product type is selected
    if (productType) {
        setTimeout(() => {
            updateSizes(productType, currentVariationCount);
        }, 100);
    }
}

// Remove variation
function removeVariation(button) {
    const variationCard = button.closest('.variation-card');
    variationCard.remove();
}

// Image preview function
function previewImages(input, variationIndex) {
    const previewContainer = document.getElementById(`image-preview-${variationIndex}`);
    previewContainer.innerHTML = '';
    
    if (input.files && input.files.length > 0) {
        const previewGrid = document.createElement('div');
        previewGrid.className = 'image-preview-grid';
        
        Array.from(input.files).forEach((file, index) => {
            const reader = new FileReader();
            reader.onload = function(e) {
                const imageWrapper = document.createElement('div');
                imageWrapper.className = 'image-preview-item';
                imageWrapper.innerHTML = `
                    <div class="image-wrapper">
                        <img src="${e.target.result}" alt="Preview ${index + 1}" class="image-preview">
                        <button type="button" class="btn-remove-image" onclick="removeImagePreview(this, '${file.name}', ${variationIndex})">
                            <i class="fa fa-times"></i>
                        </button>
                    </div>
                    <small class="image-name">${file.name}</small>
                    <small class="image-size">${(file.size / 1024).toFixed(2)} KB</small>
                `;
                previewGrid.appendChild(imageWrapper);
            };
            reader.readAsDataURL(file);
        });
        
        previewContainer.appendChild(previewGrid);
        
        const countBadge = document.createElement('div');
        countBadge.className = 'image-count-badge';
        countBadge.innerHTML = `<span class="badge bg-dark">${input.files.length} image(s) selected</span>`;
        previewContainer.insertBefore(countBadge, previewGrid);
    }
}

// Remove image preview
function removeImagePreview(button, fileName, variationIndex) {
    button.closest('.image-preview-item').remove();
    
    const previewContainer = document.getElementById(`image-preview-${variationIndex}`);
    const countBadge = previewContainer.querySelector('.image-count-badge');
    const remainingItems = previewContainer.querySelectorAll('.image-preview-item').length;
    
    if (countBadge) {
        countBadge.innerHTML = `<span class="badge bg-dark">${remainingItems} image(s) selected</span>`;
    }
    
    toastr.info(`Image removed`);
}

// Document ready
$(document).ready(function() {
    // Product type change handler
    $('#product_type').on('change', function() {
        const productType = this.value;
        
        // Update sizes for all existing variations
        $('[id^="size-selection-"]').each(function() {
            const variationIndex = this.id.split('-')[2];
            updateSizes(productType, variationIndex);
        });
    });

    // Category -> Subcategory AJAX dynamic loading
    $('#category_id').on('change', function() {
        const categoryId = this.value;
        const subcategorySelect = $('#subcategory_id');
        const subsubcategorySelect = $('#subsubcategory_id');

        if (!categoryId) {
            subcategorySelect.html('<option value="">Select Subcategory</option>');
            subsubcategorySelect.html('<option value="">Select Subcategory</option>');
            return;
        }

        // Show loading
        subcategorySelect.html('<option value="">Loading...</option>');
        subsubcategorySelect.html('<option value="">Select Subcategory</option>');

        $.ajax({
            url: "{{ url('get-subcategories') }}/" + categoryId,
            type: 'GET',
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(data) {
                let options = '<option value="">Select Subcategory</option>';
                if (data && data.length > 0) {
                    data.forEach(function(subcat) {
                        options += `<option value="${subcat.id}">${subcat.name}</option>`;
                    });
                } else {
                    options = '<option value="">No subcategories available</option>';
                }
                subcategorySelect.html(options);
            },
            error: function(xhr, status, error) {
                console.error('Error fetching subcategories:', error);
                console.error('Response:', xhr.responseText);
                subcategorySelect.html('<option value="">Error loading subcategories</option>');
                subsubcategorySelect.html('<option value="">Select Subcategory</option>');
                toastr.error('Unable to fetch subcategories. Please try again.');
            }
        });
    });

    // Subcategory -> Sub Sub Category AJAX dynamic loading
    $('#subcategory_id').on('change', function() {
        const subcategoryId = this.value;
        const subsubcategorySelect = $('#subsubcategory_id');

        if (!subcategoryId) {
            subsubcategorySelect.html('<option value="">Select Subcategory</option>');
            return;
        }

        subsubcategorySelect.html('<option value="">Loading...</option>');

        $.ajax({
            url: "{{ url('get-sub-subcategories') }}/" + subcategoryId,
            type: 'GET',
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(data) {
                let options = '<option value="">Select Subcategory</option>';
                if (data && data.length > 0) {
                    data.forEach(function(item) {
                        options += `<option value="${item.id}">${item.name}</option>`;
                    });
                } else {
                    options = '<option value="">No subcategories available</option>';
                }
                subsubcategorySelect.html(options);

                const selectedSubSub = "{{ old('subsubcategory_id', $editData->subsubcategory_id ?? '') }}";
                if (selectedSubSub) {
                    subsubcategorySelect.val(selectedSubSub);
                }
            },
            error: function(xhr, status, error) {
                console.error('Error fetching sub-subcategories:', error);
                console.error('Response:', xhr.responseText);
                subsubcategorySelect.html('<option value="">Error loading subcategories</option>');
                toastr.error('Unable to fetch subcategories. Please try again.');
            }
        });
    });

    // Initialize with default product type if editing
    const initialProductType = $('#product_type').val();
    if (initialProductType) {
        updateSizes(initialProductType, 0);
    }

    const initialSubcategoryId = $('#subcategory_id').val();
    if (initialSubcategoryId) {
        $('#subcategory_id').trigger('change');
    }

    // Form validation
    $('#productForm').on('submit', function(e) {
        const variations = $('.variation-card');
        let hasValidVariation = false;
        
        variations.each(function() {
            const colorSelect = $(this).find('select[name="color_ids[]"]');
            const sizeCheckboxes = $(this).find('input[type="checkbox"]:checked');
            
            if (colorSelect.val() && sizeCheckboxes.length > 0) {
                hasValidVariation = true;
                return false; // break loop
            }
        });
        
        if (!hasValidVariation) {
            e.preventDefault();
            toastr.error('Please add at least one variation with color and size selected.');
            return false;
        }
        
        // Show loading state
        const submitBtn = $('button[type="submit"]');
        const originalText = submitBtn.html();
        submitBtn.html('<i class="fa fa-spinner fa-spin me-2"></i>Processing...').prop('disabled', true);
        
        // Re-enable button after 3 seconds to prevent permanent disable on validation errors
        setTimeout(() => {
            submitBtn.html(originalText).prop('disabled', false);
        }, 3000);
    });
});
</script>
@endsection
