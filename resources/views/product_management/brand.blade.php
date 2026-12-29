@extends('layout.app')
@section('title'){{('Brand Management')}}@endsection

@section('admins')
<div class="row">
    <div class="col-md-4">
        <div class="card card-orange-outline">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="mb-0">{{ isset($editData) ? 'Edit Brand' : 'Add Brand' }}</h4>
            </div>
            <form action="{{ route('brand') }}" method="POST" id="brandForm">
                @csrf
                <div class="card-body">
                    <input type="hidden" name="fee_id" id="fee_id">

                    <div class="row">
                        <div class="col-md-12 mb-2">
                            <label for="name">Brand Name <span class="text-danger">*</span></label>
                            <input type="text" id="fee_name" name="name" class="form-control" 
                                   placeholder="e.g. Premium Quality, Classic Collection" required>
                            <small class="text-muted">Enter brand name (will be displayed to customers)</small>
                            @error('name')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="col-md-12 mb-2">
                            <label for="description">Brand Description</label>
                            <textarea name="description" id="description" class="form-control" rows="3"
                                      placeholder="Brief description about this brand..."></textarea>
                            <small class="text-muted">Optional description for internal reference</small>
                        </div>

                        <div class="col-md-12 mb-2">
                            <label for="brand_type">Brand Category</label>
                            <select name="brand_type" id="brand_type" class="form-control">
                                <option value="">Select Brand Category</option>
                                <option value="premium">Premium (High-end products)</option>
                                <option value="standard">Standard (Regular quality)</option>
                                <option value="budget">Budget (Affordable products)</option>
                                <option value="luxury">Luxury (Premium luxury items)</option>
                                <option value="eco">Eco-Friendly (Sustainable products)</option>
                                <option value="sports">Sports (Athletic/fitness themed)</option>
                                <option value="custom">Custom (Professional printing)</option>
                                <option value="other">Other</option>
                            </select>
                            <small class="text-muted">Helps in organizing brands by market segment</small>
                        </div>

                        <div class="col-md-12 mb-2">
                            <label for="order_by">Display Order</label>
                            <input type="number" name="order_by" id="order_by" class="form-control" 
                                   placeholder="1, 2, 3..." value="0">
                            <small class="text-muted">Lower numbers appear first in product selection</small>
                        </div>

                        <div class="col-md-12 mb-2">
                            <label for="status">Status <span class="text-danger">*</span></label>
                            <select name="status" id="status" class="form-control" required>
                                <option value="1">Active</option>
                                <option value="0">Inactive</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="card-footer text-center">
                    <button type="submit" class="btn btn-primary">{{ isset($editData) ? 'Update Brand' : 'Add Brand' }}</button>
                    <button type="button" class="btn btn-secondary" onclick="resetForm()">Reset</button>
                </div>
            </form>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card card-orange-outline">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="mb-0">Brand Management</h4>
                <div class="d-flex align-items-center">
                    <div class="btn-group me-2" role="group">
                        <button type="button" class="btn btn-sm btn-outline-primary active" onclick="filterBrands('all')">All</button>
                        <button type="button" class="btn btn-sm btn-outline-success" onclick="filterBrands('premium')">Premium</button>
                        <button type="button" class="btn btn-sm btn-outline-info" onclick="filterBrands('standard')">Standard</button>
                        <button type="button" class="btn btn-sm btn-outline-warning" onclick="filterBrands('budget')">Budget</button>
                    </div>
                    <span class="badge bg-info">Total: {{ $feePlans->count() }}</span>
                </div>
            </div>
            <div class="card-body table-responsive">
                <table class="table table-bordered table-striped" id="brandsTable">
                    <thead class="table-dark">
                        <tr>
                            <th>SR</th>
                            <th>Brand Name</th>
                            <th>Category</th>
                            <th>Description</th>
                            <th>Order</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($feePlans->sortBy('order_by') as $key => $brand)
                        <tr data-category="{{ $brand->brand_type ?? 'other' }}">
                            <td>{{ $key+1 }}</td>
                            <td>
                                <strong>{{ $brand->name }}</strong>
                                @if($brand->brand_type)
                                    <br><small class="text-muted">{{ ucfirst($brand->brand_type) }} Brand</small>
                                @endif
                            </td>
                            <td>
                                @if($brand->brand_type)
                                    @php
                                        $categoryColors = [
                                            'premium' => 'warning',
                                            'standard' => 'primary',
                                            'budget' => 'success',
                                            'luxury' => 'danger',
                                            'eco' => 'info',
                                            'sports' => 'secondary',
                                            'custom' => 'dark',
                                            'other' => 'light'
                                        ];
                                        $color = $categoryColors[$brand->brand_type] ?? 'secondary';
                                    @endphp
                                    <span class="badge bg-{{ $color }}">{{ ucfirst($brand->brand_type) }}</span>
                                @else
                                    <span class="badge bg-light text-dark">Uncategorized</span>
                                @endif
                            </td>
                            <td>
                                @if($brand->description)
                                    {{ Str::limit($brand->description, 50) }}
                                @else
                                    <span class="text-muted">No description</span>
                                @endif
                            </td>
                            <td>
                                <span class="badge bg-secondary">{{ $brand->order_by ?? 0 }}</span>
                            </td>
                            <td>
                                @if($brand->status)
                                    <span class="badge bg-success">Active</span>
                                @else
                                    <span class="badge bg-danger">Inactive</span>
                                @endif
                            </td>
                            <td>
                                <div class="btn-group" role="group">
                                    <button type="button" class="btn btn-sm btn-outline-primary brand_edit" 
                                            data-id="{{ $brand->id }}" title="Edit Brand">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M16.7574 2.99678L9.29145 10.4627L9.29886 14.7099L13.537 14.7024L21 7.23943V19.9968C21 20.5491 20.5523 20.9968 20 20.9968H4C3.44772 20.9968 3 20.5491 3 19.9968V3.99678C3 3.4445 3.44772 2.99678 4 2.99678H16.7574ZM20.4853 2.09729L21.8995 3.5115L12.7071 12.7039L11.2954 12.7064L11.2929 11.2897L20.4853 2.09729Z"></path>
                                        </svg>
                                    </button>
                                    <a href="{{ route('brand.delete', $brand->id) }}" 
                                       onclick="return confirm('Are you sure you want to delete this brand?');"
                                       class="btn btn-sm btn-outline-danger" title="Delete Brand">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="14" height="14" fill="currentColor">
                                            <path d="M4 8H20V21C20 21.5523 19.5523 22 19 22H5C4.44772 22 4 21.5523 4 21V8ZM7 5V3C7 2.44772 7.44772 2 8 2H16C16.5523 2 17 2.44772 17 3V5H22V7H2V5H7ZM9 4V5H15V4H9ZM9 12V18H11V12H9ZM13 12V18H15V12H13Z"></path>
                                        </svg>
                                    </a>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>

                @if($feePlans->count() == 0)
                    <div class="text-center py-4">
                        <div class="mb-3">
                            <svg xmlns="http://www.w3.org/2000/svg" width="64" height="64" fill="currentColor" class="text-muted" viewBox="0 0 16 16">
                                <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14zm0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16z"/>
                                <path d="M7.002 11a1 1 0 1 1 2 0 1 1 0 0 1-2 0zM7.1 4.995a.905.905 0 1 1 1.8 0l-.35 3.507a.552.552 0 0 1-1.1 0L7.1 4.995z"/>
                            </svg>
                        </div>
                        <h5 class="text-muted">No Brands Found</h5>
                        <p class="text-muted">Start by adding your first product brand</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<script>
    var brands = @json($feePlans);

    // Edit brand functionality
    $(document).on('click', '.brand_edit', function() {
        var id = $(this).data('id');
        if(id) {
            var brand = brands.find(b => b.id == id);
            if(brand) {
                $('#fee_id').val(brand.id);
                $('#fee_name').val(brand.name);
                $('#description').val(brand.description || '');
                $('#brand_type').val(brand.brand_type || '');
                $('#order_by').val(brand.order_by || 0);
                $('#status').val(brand.status);
                
                // Update form title
                $('.card-header h4').text('Edit Brand');
                $('button[type="submit"]').text('Update Brand');
            }
        }
    });

    // Reset form
    function resetForm() {
        $('#fee_id, #fee_name, #description, #brand_type, #order_by').val('');
        $('#status').val('1');
        $('.card-header h4').text('Add Brand');
        $('button[type="submit"]').text('Add Brand');
    }

    // Filter brands by category
    function filterBrands(category) {
        const rows = document.querySelectorAll('#brandsTable tbody tr');
        
        rows.forEach(row => {
            if (category === 'all') {
                row.style.display = '';
            } else {
                const rowCategory = row.getAttribute('data-category');
                row.style.display = rowCategory === category ? '' : 'none';
            }
        });

        // Update active button
        document.querySelectorAll('.btn-group button').forEach(btn => {
            btn.classList.remove('active');
        });
        event.target.classList.add('active');
    }

    // Brand name suggestions based on type
    $('#brand_type').change(function() {
        const type = $(this).val();
        const suggestions = {
            'premium': ['Premium Quality', 'Elite Collection', 'Signature Series'],
            'standard': ['Classic Collection', 'Standard Line', 'Essential Series'],
            'budget': ['Budget Friendly', 'Value Collection', 'Economy Line'],
            'luxury': ['Luxury Line', 'Platinum Series', 'Executive Collection'],
            'eco': ['Eco Friendly', 'Green Collection', 'Sustainable Line'],
            'sports': ['Sports Edition', 'Athletic Series', 'Fitness Line'],
            'custom': ['Custom Pro', 'Professional Print', 'Design Studio']
        };
        
        if (suggestions[type] && !$('#fee_name').val()) {
            // Could show suggestions in a dropdown or tooltip
            console.log('Suggestions for ' + type + ':', suggestions[type]);
        }
    });
</script>

<style>
    .btn-group .btn.active {
        background-color: var(--bs-primary);
        color: white;
        border-color: var(--bs-primary);
    }
    
    .table tbody tr[style*="display: none"] {
        display: none !important;
    }
</style>
@endsection