@extends('layout.app')
@section('title'){{('Create Category')}}@endsection

@section('admins')
<div class="row">
    <div class="col-md-12">
        <div class="card card-orange-outline">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4>{{ isset($editData) ? 'Edit Category' : 'Create Category' }}</h4>
                <a href="{{ route('categories') }}" class="btn btn-secondary">Category List</a>
            </div>
            <form action="{{ route('categories.add', $editData->id ?? '') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="card-body row">

                    {{-- Category Name --}}
                    <div class="col-md-6 mb-2">
                        <label>Category Name <span class="text-danger">*</span></label>
                        <input type="text" placeholder="e.g. Mobile Cases, T-Shirts, Photo Frames" name="name" class="form-control" value="{{ old('name', $editData->name ?? '') }}">
                        @error('name') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    {{-- Category Type --}}
                    <div class="col-md-6 mb-2">
                        <label>Category Type <span class="text-danger">*</span></label>
                        <select name="category_type" id="category_type" class="form-control">
                            <option value="">Select Category Type</option>
                            <option value="mobile_accessories" {{ old('category_type', $editData->category_type ?? '') == 'mobile_accessories' ? 'selected' : '' }}>Mobile Accessories</option>
                            <option value="clothing" {{ old('category_type', $editData->category_type ?? '') == 'clothing' ? 'selected' : '' }}>Clothing & Apparel</option>
                            <option value="home_decor" {{ old('category_type', $editData->category_type ?? '') == 'home_decor' ? 'selected' : '' }}>Home Decor</option>
                            <option value="gifts" {{ old('category_type', $editData->category_type ?? '') == 'gifts' ? 'selected' : '' }}>Gifts & Personalized</option>
                            <option value="stationery" {{ old('category_type', $editData->category_type ?? '') == 'stationery' ? 'selected' : '' }}>Stationery</option>
                            <option value="other" {{ old('category_type', $editData->category_type ?? '') == 'other' ? 'selected' : '' }}>Other</option>
                        </select>
                        @error('category_type') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    {{-- Description --}}
                    <div class="col-md-12 mb-2">
                        <label>Description</label>
                        <textarea name="description" placeholder="Describe what products this category includes..." class="form-control" rows="3">{{ old('description', $editData->description ?? '') }}</textarea>
                        @error('description') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    {{-- URL Key --}}
                    <div class="col-md-4 mb-2">
                        <label>URL Key</label>
                        <input type="text" name="url_key" placeholder="mobile-cases, t-shirts, photo-frames" class="form-control" value="{{ old('url_key', $editData->url_key ?? '') }}">
                        <small class="text-muted">Used in website URLs (auto-generated if empty)</small>
                        @error('url_key') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    {{-- Display Order --}}
                    <div class="col-md-4 mb-2">
                        <label>Display Order</label>
                        <input type="number" name="order_by" placeholder="1, 2, 3..." class="form-control" value="{{ old('order_by', $editData->order_by ?? '0') }}">
                        <small class="text-muted">Lower numbers appear first</small>
                        @error('order_by') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    {{-- Status --}}
                    <div class="col-md-4 mb-2">
                        <label>Status <span class="text-danger">*</span></label>
                        <select name="status" class="form-control">
                            <option value="1" {{ old('status', $editData->status ?? '1') == '1' ? 'selected' : '' }}>Active</option>
                            <option value="0" {{ old('status', $editData->status ?? '') == '0' ? 'selected' : '' }}>Inactive</option>
                        </select>
                        @error('status') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    {{-- Category Icon --}}
                    <div class="col-md-4 mb-2">
                        <label>Category Icon</label>
                        <input type="file" name="icon" class="form-control" accept="image/*">
                        <small class="text-muted">Small icon for navigation (64x64 recommended)</small>
                        @if(isset($editData->icon)) 
                            <div class="mt-2">
                                <img src="{{ url('uploads/category/'.$editData->icon) }}" height="40" class="border rounded">
                                <small class="text-muted d-block">Current Icon</small>
                            </div>
                        @endif
                        @error('icon') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    {{-- Desktop Banner Image --}}
                    <div class="col-md-4 mb-2">
                        <label>Desktop Banner</label>
                        <input type="file" name="desktop_image" class="form-control" accept="image/*">
                        <small class="text-muted">Banner for desktop view (1200x400 recommended)</small>
                        @if(isset($editData->desktop_image)) 
                            <div class="mt-2">
                                <img src="{{ url('uploads/category/'.$editData->desktop_image) }}" height="40" class="border rounded">
                                <small class="text-muted d-block">Current Desktop Banner</small>
                            </div>
                        @endif
                        @error('desktop_image') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    {{-- Mobile Banner Image --}}
                    <div class="col-md-4 mb-2">
                        <label>Mobile Banner</label>
                        <input type="file" name="mobile_image" class="form-control" accept="image/*">
                        <small class="text-muted">Banner for mobile view (800x300 recommended)</small>
                        @if(isset($editData->mobile_image)) 
                            <div class="mt-2">
                                <img src="{{ url('uploads/category/'.$editData->mobile_image) }}" height="40" class="border rounded">
                                <small class="text-muted d-block">Current Mobile Banner</small>
                            </div>
                        @endif
                        @error('mobile_image') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    {{-- Category Features (for product requirements) --}}
                    <div class="col-md-12 mb-3">
                        <label>Category Features</label>
                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="features[]" value="custom_design" id="custom_design"
                                           {{ in_array('custom_design', old('features', isset($editData->features) ? json_decode($editData->features, true) ?? [] : [])) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="custom_design">Custom Design</label>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="features[]" value="multiple_sizes" id="multiple_sizes"
                                           {{ in_array('multiple_sizes', old('features', isset($editData->features) ? json_decode($editData->features, true) ?? [] : [])) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="multiple_sizes">Multiple Sizes</label>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="features[]" value="color_variants" id="color_variants"
                                           {{ in_array('color_variants', old('features', isset($editData->features) ? json_decode($editData->features, true) ?? [] : [])) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="color_variants">Color Variants</label>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="features[]" value="personalization" id="personalization"
                                           {{ in_array('personalization', old('features', isset($editData->features) ? json_decode($editData->features, true) ?? [] : [])) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="personalization">Personalization</label>
                                </div>
                            </div>
                        </div>
                        <small class="text-muted">Select features that products in this category will support</small>
                    </div>

                </div>
                <div class="card-footer text-center">
                    <button class="btn btn-primary">{{ isset($editData) ? 'Update Category' : 'Create Category' }}</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('demo')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Auto-generate URL key from name
    const nameInput = document.querySelector('input[name="name"]');
    const urlKeyInput = document.querySelector('input[name="url_key"]');
    
    nameInput.addEventListener('input', function() {
        if (!urlKeyInput.value) {
            const urlKey = this.value
                .toLowerCase()
                .replace(/[^a-z0-9\s-]/g, '')
                .replace(/\s+/g, '-')
                .replace(/-+/g, '-')
                .trim('-');
            urlKeyInput.value = urlKey;
        }
    });
    
    // Category type suggestions
    const categoryTypeSelect = document.getElementById('category_type');
    const nameField = document.querySelector('input[name="name"]');
    
    categoryTypeSelect.addEventListener('change', function() {
        const type = this.value;
        const suggestions = {
            'mobile_accessories': ['Mobile Cases', 'Phone Covers', 'Screen Protectors', 'Mobile Stands'],
            'clothing': ['T-Shirts', 'Hoodies', 'Shirts', 'Caps', 'Jackets'],
            'home_decor': ['Photo Frames', 'Wall Art', 'Cushions', 'Mugs', 'Clocks'],
            'gifts': ['Personalized Gifts', 'Custom Mugs', 'Photo Gifts', 'Anniversary Gifts'],
            'stationery': ['Notebooks', 'Pens', 'Diaries', 'Calendars', 'Stickers']
        };
        
        if (suggestions[type] && !nameField.value) {
            // Could show suggestions in a dropdown or tooltip
            console.log('Suggestions for ' + type + ':', suggestions[type]);
        }
    });
});
</script>
@endsection
