@extends('layout.app')

@section('title', 'Create Product')

@section('admins')
<div class="row">
    <div class="col-md-12">
        <!-- Header Card -->
        <div class="card card-orange-outline mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="mb-0">
                    <i class="fa fa-plus-circle me-2"></i>Create New Product
                </h4>
                <div>
                    <a href="{{ route('products') }}" class="btn btn-secondary btn-sm">
                        <i class="fa fa-arrow-left me-1"></i>Back to Products
                    </a>
                </div>
            </div>
        </div>

        <!-- Progress Steps -->
        <div class="card card-orange-outline mb-4">
            <div class="card-body">
                <div class="progress-steps">
                    <div class="step active" data-step="1">
                        <div class="step-number">1</div>
                        <div class="step-title">Basic Info</div>
                    </div>
                    <div class="step" data-step="2">
                        <div class="step-number">2</div>
                        <div class="step-title">Variations</div>
                    </div>
                    <div class="step" data-step="3">
                        <div class="step-number">3</div>
                        <div class="step-title">Review</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Form -->
        <form id="productCreateForm" enctype="multipart/form-data">
            @csrf
            
            <!-- Step 1: Basic Information -->
            <div class="step-content active" id="step-1">
                <div class="card card-orange-outline">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="fa fa-info-circle me-2"></i>Product Information
                        </h5>
                    </div>
                    <div class="card-body row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label required">Product Name</label>
                            <input type="text" name="name" class="form-control" placeholder="e.g. Premium Cotton T-Shirt" required>
                            <small class="text-muted">Enter a descriptive product name that customers will see</small>
                            <div class="invalid-feedback"></div>
                        </div>
                        
                        <div class="col-md-3 mb-3">
                            <label class="form-label required">Category</label>
                            <select name="category_id" id="category_id" class="form-control" required>
                                <option value="">Select Category</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                                @endforeach
                            </select>
                            <small class="text-muted">Choose the main product category</small>
                            <div class="invalid-feedback"></div>
                        </div>
                        
                        <div class="col-md-3 mb-3">
                            <label class="form-label">Subcategory</label>
                            <select name="subcategory_id" id="subcategory_id" class="form-control">
                                <option value="">Select Subcategory</option>
                            </select>
                            <small class="text-muted">Optional: Select a subcategory for better organization</small>
                            <div class="invalid-feedback"></div>
                        </div>
                        
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Brand</label>
                            <select name="brand_id" class="form-control">
                                <option value="">Select Brand</option>
                                @foreach($brands as $brand)
                                    <option value="{{ $brand->id }}">{{ $brand->name }}</option>
                                @endforeach
                            </select>
                            <small class="text-muted">Select the brand or leave empty if not applicable</small>
                        </div>
                        
                        <div class="col-md-4 mb-3">
                            <label class="form-label required">Product Type</label>
                            <select name="type" id="product_type" class="form-control" required>
                                <option value="">Select Type</option>
                                <option value="t_shirt">T-Shirt</option>
                                <option value="shirt">Shirt</option>
                                <option value="hoodie">Hoodie</option>
                                <option value="jeans">Jeans</option>
                                <option value="mug">Mug</option>
                                <option value="phone_case">Phone Case</option>
                                <option value="frame">Photo Frame</option>
                                <option value="cap">Cap</option>
                                <option value="bag">Bag</option>
                                <option value="other">Other</option>
                            </select>
                            <small class="text-muted">Product type determines available sizes and variations</small>
                            <div class="invalid-feedback"></div>
                        </div>
                        
                        <div class="col-md-4 mb-3">
                            <label class="form-label required">Status</label>
                            <select name="status" class="form-control" required>
                                <option value="1">Active</option>
                                <option value="0">Inactive</option>
                            </select>
                            <small class="text-muted">Active products are visible to customers</small>
                        </div>

                        <div class="col-md-4 mb-3">
                            <label class="form-label required">Customizable</label>
                            <select name="customizable" class="form-control" required>
                                <option value="no" selected>No</option>
                                <option value="yes">Yes</option>
                            </select>
                            <small class="text-muted">Allow customers to customize this product</small>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label class="form-label required">Base Price (₹)</label>
                            <input type="number" name="price" class="form-control" step="0.01" min="0" placeholder="0.00" required>
                            <small class="text-muted">Default price for this product (can be overridden per variation)</small>
                            <div class="invalid-feedback"></div>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Discount Price (₹)</label>
                            <input type="number" name="discount_price" class="form-control" step="0.01" min="0" placeholder="0.00">
                            <small class="text-muted">Leave empty if no discount is applicable</small>
                        </div>
                        
                        <div class="col-12 mb-3">
                            <label class="form-label">Product Description</label>
                            <textarea name="description" class="form-control" rows="4" placeholder="Describe your product features, material, care instructions, etc."></textarea>
                            <small class="text-muted">Provide detailed information about the product for customers</small>
                        </div>
                    </div>
                    <div class="card-footer text-end">
                        <button type="button" class="btn btn-primary" onclick="nextStep(2)">
                            Next: Add Variations <i class="fa fa-arrow-right ms-1"></i>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Step 2: Variations -->
            <div class="step-content" id="step-2">
                <div class="card card-orange-outline">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">
                            <i class="fa fa-palette me-2"></i>Product Variations
                        </h5>
                        <button type="button" class="btn btn-success btn-sm" onclick="addVariation()">
                            <i class="fa fa-plus me-1"></i>Add Variation
                        </button>
                    </div>
                    <div class="card-body">
                        <div class="alert alert-info">
                            <i class="fa fa-info-circle me-2"></i>
                            <strong>Add Variations:</strong> Create different combinations of sizes and colors for your product. Each variation can have its own price and image.
                        </div>
                        
                        <div id="variations-container">
                            <!-- Variations will be added here dynamically -->
                        </div>
                    </div>
                    <div class="card-footer d-flex justify-content-between">
                        <button type="button" class="btn btn-secondary" onclick="prevStep(1)">
                            <i class="fa fa-arrow-left me-1"></i>Previous
                        </button>
                        <button type="button" class="btn btn-primary" onclick="nextStep(3)">
                            Next: Review <i class="fa fa-arrow-right ms-1"></i>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Step 3: Review -->
            <div class="step-content" id="step-3">
                <div class="card card-orange-outline">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="fa fa-check-circle me-2"></i>Review & Submit
                        </h5>
                    </div>
                    <div class="card-body">
                        <div id="review-content">
                            <!-- Review content will be populated here -->
                        </div>
                    </div>
                    <div class="card-footer d-flex justify-content-between">
                        <button type="button" class="btn btn-secondary" onclick="prevStep(2)">
                            <i class="fa fa-arrow-left me-1"></i>Previous
                        </button>
                        <button type="submit" class="btn btn-success btn-lg">
                            <i class="fa fa-save me-2"></i>Create Product
                        </button>
                    </div>
                </div>
            </div>

        </form>
    </div>
</div>
@endsection

@section('demo')
<style>
/* Progress Steps - Theme Matching */
.progress-steps {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 2rem;
    position: relative;
}

.progress-steps::before {
    content: '';
    position: absolute;
    top: 20px;
    left: 20%;
    right: 20%;
    height: 2px;
    background: #e9ecef;
    z-index: 1;
}

.step {
    display: flex;
    flex-direction: column;
    align-items: center;
    position: relative;
    z-index: 2;
}

.step-number {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: #e9ecef;
    color: #6c757d;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 600;
    margin-bottom: 0.5rem;
    transition: all 0.3s ease;
    border: 2px solid #e9ecef;
}

.step.active .step-number {
    background: #ff6b35;
    color: white;
    border-color: #ff6b35;
}

.step.completed .step-number {
    background: #28a745;
    color: white;
    border-color: #28a745;
}

.step-title {
    font-size: 0.875rem;
    font-weight: 500;
    color: #6c757d;
}

.step.active .step-title {
    color: #ff6b35;
    font-weight: 600;
}

/* Step Content */
.step-content {
    display: none;
    margin-bottom: 2rem;
}

.step-content.active {
    display: block;
    animation: fadeIn 0.3s ease-in;
}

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

/* Loading States */
.loading {
    opacity: 0.6;
    pointer-events: none;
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
    .progress-steps {
        gap: 1rem;
    }
    
    .step-number {
        width: 35px;
        height: 35px;
        font-size: 0.875rem;
    }
    
    .step-title {
        font-size: 0.7rem;
    }
    
    .variation-card {
        padding: 1rem;
    }
}
</style>

<script>
// Global variables
let currentStep = 1;
let variationCount = 0;
let allSizes = @json($sizes);
let allColors = @json($colors);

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

// Step Navigation
function nextStep(step) {
    if (validateCurrentStep()) {
        showStep(step);
    }
}

function prevStep(step) {
    showStep(step);
}

function showStep(step) {
    // Hide all steps
    $('.step-content').removeClass('active');
    $('.step').removeClass('active completed');
    
    // Show current step
    $(`#step-${step}`).addClass('active fade-in');
    $(`.step[data-step="${step}"]`).addClass('active');
    
    // Mark previous steps as completed
    for (let i = 1; i < step; i++) {
        $(`.step[data-step="${i}"]`).addClass('completed');
    }
    
    currentStep = step;
    
    // Special handling for review step
    if (step === 3) {
        generateReview();
    }
    
    // Scroll to top
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

// Validation
function validateCurrentStep() {
    let isValid = true;
    
    if (currentStep === 1) {
        // Validate basic info
        const requiredFields = ['name', 'category_id', 'type', 'price', 'status'];
        requiredFields.forEach(field => {
            const input = $(`[name="${field}"]`);
            if (!input.val()) {
                showFieldError(input, 'This field is required');
                isValid = false;
            } else {
                clearFieldError(input);
            }
        });
    } else if (currentStep === 2) {
        // Validate variations
        const variations = $('.variation-card');
        if (variations.length === 0) {
            toastr.error('Please add at least one product variation');
            isValid = false;
        } else {
            variations.each(function() {
                const colorSelect = $(this).find('[name$="[color_id]"]');
                const sizeCheckboxes = $(this).find('[name$="[sizes][]"]:checked');
                
                if (!colorSelect.val()) {
                    showFieldError(colorSelect, 'Color is required');
                    isValid = false;
                }
                
                if (sizeCheckboxes.length === 0) {
                    toastr.error('Please select at least one size for each variation');
                    isValid = false;
                }
            });
        }
    }
    
    return isValid;
}

function showFieldError(input, message) {
    input.addClass('is-invalid');
    input.siblings('.invalid-feedback').text(message);
}

function clearFieldError(input) {
    input.removeClass('is-invalid');
    input.siblings('.invalid-feedback').text('');
}

// Variation Management
function addVariation() {
    const productType = $('#product_type').val();
    if (!productType) {
        toastr.warning('Please select a product type first');
        return;
    }
    
    const availableSizes = sizeOptions[productType] || [];
    
    const variationHtml = `
        <div class="variation-card fade-in" data-variation="${variationCount}">
            <button type="button" class="btn btn-sm btn-outline-danger" style="position: absolute; top: 10px; right: 10px;" onclick="removeVariation(this)">
                <i class="fa fa-times"></i> Remove
            </button>
            
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label class="form-label required">Available Sizes</label>
                    <div class="size-selection">
                        ${availableSizes.length > 0 ? availableSizes.map(size => `
                            <div class="form-check mb-2">
                                <input type="checkbox" name="variations[${variationCount}][sizes][]" value="${size.id}" id="size_${size.id}_${variationCount}" class="form-check-input">
                                <label for="size_${size.id}_${variationCount}" class="form-check-label">${size.name}</label>
                            </div>
                        `).join('') : '<div class="text-muted text-center py-2">No sizes available</div>'}
                    </div>
                    <small class="text-muted">Select one or more sizes for this variation</small>
                </div>
                
                <div class="col-md-3 mb-3">
                    <label class="form-label required">Color</label>
                    <select name="variations[${variationCount}][color_id]" class="form-control" required>
                        <option value="">Select Color</option>
                        ${allColors.map(color => `
                            <option value="${color.id}" data-hex="${color.hex_code || '#000000'}">
                                ${color.name}
                            </option>
                        `).join('')}
                    </select>
                    <small class="text-muted">Choose the color for this variation</small>
                </div>
                
                <div class="col-md-2 mb-3">
                    <label class="form-label">Custom Price (₹)</label>
                    <input type="number" name="variations[${variationCount}][mrp]" class="form-control" step="0.01" min="0" placeholder="Optional">
                    <small class="text-muted">Leave empty to use base price</small>
                </div>
                
                <div class="col-md-3 mb-3">
                    <label class="form-label">Product Images</label>
                    <input type="file" name="variations[${variationCount}][image]" class="form-control" accept="image/*" multiple onchange="previewImages(this, ${variationCount})">
                    <small class="text-muted">Upload multiple product images for this variation</small>
                    <div id="image-preview-${variationCount}" class="image-preview-container mt-2"></div>
                </div>
            </div>
        </div>
    `;
    
    $('#variations-container').append(variationHtml);
    variationCount++;
}

function removeVariation(button) {
    $(button).closest('.variation-card').remove();
}

function previewImage(input, index) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            $(`#image-preview-${index}`).html(`
                <img src="${e.target.result}" class="image-preview" alt="Preview">
            `);
        };
        reader.readAsDataURL(input.files[0]);
    }
}

// Image preview function for multiple images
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

// Review Generation
function generateReview() {
    const formData = new FormData($('#productCreateForm')[0]);
    
    let reviewHtml = `
        <div class="row">
            <div class="col-md-6">
                <h6 class="mb-3">Product Information</h6>
                <table class="table table-sm table-bordered">
                    <tr><td><strong>Name:</strong></td><td>${formData.get('name')}</td></tr>
                    <tr><td><strong>Type:</strong></td><td>${$('#product_type option:selected').text()}</td></tr>
                    <tr><td><strong>Category:</strong></td><td>${$('#category_id option:selected').text()}</td></tr>
                    <tr><td><strong>Price:</strong></td><td>₹${formData.get('price')}</td></tr>
                    <tr><td><strong>Status:</strong></td><td>${formData.get('status') == '1' ? '<span class="badge bg-success">Active</span>' : '<span class="badge bg-danger">Inactive</span>'}</td></tr>
                </table>
            </div>
            <div class="col-md-6">
                <h6 class="mb-3">Variations (${$('.variation-card').length})</h6>
                <div class="variation-summary">
    `;
    
    $('.variation-card').each(function(index) {
        const colorText = $(this).find('[name$="[color_id]"] option:selected').text();
        const selectedSizes = $(this).find('[name$="[sizes][]"]:checked').map(function() {
            return $(this).next('label').text();
        }).get().join(', ');
        
        reviewHtml += `
            <div class="mb-2 p-2 bg-light rounded">
                <strong>Variation ${index + 1}:</strong><br>
                <small>Color: ${colorText}<br>Sizes: ${selectedSizes}</small>
            </div>
        `;
    });
    
    reviewHtml += `
                </div>
            </div>
        </div>
    `;
    
    $('#review-content').html(reviewHtml);
}

// Form Submission
$('#productCreateForm').on('submit', function(e) {
    e.preventDefault();
    
    if (!validateCurrentStep()) {
        return false;
    }
    
    const formData = new FormData(this);
    
    // Show loading state
    const submitBtn = $('button[type="submit"]');
    const originalText = submitBtn.html();
    submitBtn.html('<i class="fa fa-spinner fa-spin me-2"></i>Creating...').prop('disabled', true);
    
    $.ajax({
        url: "{{ route('product.add') }}",
        type: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        success: function(response) {
            if (response.success) {
                toastr.success(response.message);
                setTimeout(() => {
                    window.location.href = response.redirect || "{{ route('products') }}";
                }, 1500);
            } else {
                toastr.error(response.message);
            }
        },
        error: function(xhr) {
            const errors = xhr.responseJSON?.errors || {};
            Object.keys(errors).forEach(field => {
                const input = $(`[name="${field}"]`);
                showFieldError(input, errors[field][0]);
            });
            toastr.error('Please check the form for errors');
        },
        complete: function() {
            submitBtn.html(originalText).prop('disabled', false);
        }
    });
});

// Document Ready
$(document).ready(function() {
    // Category -> Subcategory AJAX
    $('#category_id').on('change', function() {
        const categoryId = this.value;
        const subcategorySelect = $('#subcategory_id');
        
        if (!categoryId) {
            subcategorySelect.html('<option value="">Select Subcategory</option>');
            return;
        }
        
        subcategorySelect.html('<option value="">Loading...</option>');
        
        $.ajax({
            url: `{{ url('get-subcategories') }}/${categoryId}`,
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
                toastr.error('Unable to fetch subcategories. Please try again.');
            }
        });
    });
    
    // Product type change - update existing variations
    $('#product_type').on('change', function() {
        const productType = this.value;
        
        // Clear existing variations when product type changes
        $('#variations-container').empty();
        variationCount = 0;
        
        if (productType) {
            // Auto-add first variation
            addVariation();
        }
    });
    
    // Initialize first step
    showStep(1);
});
</script>
@endsection
