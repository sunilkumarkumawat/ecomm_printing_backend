@extends('layout.app')
@section('title'){{('Size Management')}}@endsection

@section('admins')
<div class="row">
    <div class="col-md-4">
        <div class="card card-orange-outline">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="mb-0">{{ isset($editData) ? 'Edit Size' : 'Add Size' }}</h4>
            </div>
            <form action="{{ route('size') }}" method="POST" id="sizeForm">
                @csrf
                <div class="card-body">
                    <input type="hidden" name="fee_id" id="fee_id">

                    <div class="row">
                        <div class="col-md-12 mb-2">
                            <label for="name">Size Name <span class="text-danger">*</span></label>
                            <input type="text" id="fee_name" name="name" class="form-control" 
                                   placeholder="e.g. XL, iPhone 13, 11 oz, A4" required>
                            <small class="text-muted">Enter size name (clothing sizes, phone models, dimensions, etc.)</small>
                            @error('name')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="col-md-12 mb-2">
                            <label for="category">Size Category</label>
                            <select name="category" id="category" class="form-control">
                                <option value="">Select Category</option>
                                <option value="clothing">Clothing (XS, S, M, L, XL, etc.)</option>
                                <option value="mobile">Mobile Cases (iPhone, Samsung, etc.)</option>
                                <option value="mug">Mugs (11oz, 15oz, 20oz)</option>
                                <option value="frame">Photo Frames (4x6, 8x10, etc.)</option>
                                <option value="poster">Posters (A4, A3, A2, etc.)</option>
                                <option value="other">Other</option>
                            </select>
                            <small class="text-muted">Helps in organizing sizes by product type</small>
                        </div>

                        <div class="col-md-12 mb-2">
                            <label for="order_by">Display Order</label>
                            <input type="number" name="order_by" id="order_by" class="form-control" 
                                   placeholder="1, 2, 3..." value="0">
                            <small class="text-muted">Lower numbers appear first</small>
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
                    <button type="submit" class="btn btn-primary">{{ isset($editData) ? 'Update Size' : 'Add Size' }}</button>
                    <button type="button" class="btn btn-secondary" onclick="resetForm()">Reset</button>
                </div>
            </form>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card card-orange-outline">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="mb-0">Size Management</h4>
                <div class="btn-group" role="group">
                    <button type="button" class="btn btn-sm btn-outline-primary active" onclick="filterSizes('all')">All ({{ $feePlans->count() }})</button>
                    <button type="button" class="btn btn-sm btn-outline-success" onclick="filterSizes('clothing')">Clothing</button>
                    <button type="button" class="btn btn-sm btn-outline-info" onclick="filterSizes('mobile')">Mobile</button>
                    <button type="button" class="btn btn-sm btn-outline-warning" onclick="filterSizes('mug')">Mugs</button>
                    <button type="button" class="btn btn-sm btn-outline-secondary" onclick="filterSizes('other')">Other</button>
                </div>
            </div>
            <div class="card-body table-responsive">
                <table class="table table-bordered table-striped" id="sizesTable">
                    <thead class="table-dark">
                        <tr>
                            <th>SR</th>
                            <th>Size Name</th>
                            <th>Category</th>
                            <th>Order</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($feePlans->sortBy('order_by') as $key => $plan)
                        <tr data-category="{{ $plan->category ?? 'other' }}">
                            <td>{{ $key+1 }}</td>
                            <td>
                                <strong>{{ $plan->name }}</strong>
                                @if($plan->category)
                                    <br><small class="text-muted">{{ ucfirst($plan->category) }}</small>
                                @endif
                            </td>
                            <td>
                                @if($plan->category)
                                    @php
                                        $categoryColors = [
                                            'clothing' => 'success',
                                            'mobile' => 'info',
                                            'mug' => 'warning',
                                            'frame' => 'secondary',
                                            'poster' => 'primary',
                                            'other' => 'dark'
                                        ];
                                        $color = $categoryColors[$plan->category] ?? 'secondary';
                                    @endphp
                                    <span class="badge bg-{{ $color }}">{{ ucfirst($plan->category) }}</span>
                                @else
                                    <span class="badge bg-light text-dark">Uncategorized</span>
                                @endif
                            </td>
                            <td>
                                <span class="badge bg-secondary">{{ $plan->order_by ?? 0 }}</span>
                            </td>
                            <td>
                                @if($plan->status)
                                    <span class="badge bg-success">Active</span>
                                @else
                                    <span class="badge bg-danger">Inactive</span>
                                @endif
                            </td>
                            <td>
                                <div class="btn-group" role="group">
                                    <button type="button" class="btn btn-sm btn-outline-primary size_edit" 
                                            data-id="{{ $plan->id }}" title="Edit Size">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M16.7574 2.99678L9.29145 10.4627L9.29886 14.7099L13.537 14.7024L21 7.23943V19.9968C21 20.5491 20.5523 20.9968 20 20.9968H4C3.44772 20.9968 3 20.5491 3 19.9968V3.99678C3 3.4445 3.44772 2.99678 4 2.99678H16.7574ZM20.4853 2.09729L21.8995 3.5115L12.7071 12.7039L11.2954 12.7064L11.2929 11.2897L20.4853 2.09729Z"></path>
                                        </svg>
                                    </button>
                                    <a href="{{ route('size.delete', $plan->id) }}" 
                                       onclick="return confirm('Are you sure you want to delete this size?');"
                                       class="btn btn-sm btn-outline-danger" title="Delete Size">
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
                        <h5 class="text-muted">No Sizes Found</h5>
                        <p class="text-muted">Start by adding your first product size</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<script>
    var sizes = @json($feePlans);

    // Edit size functionality
    $(document).on('click', '.size_edit', function() {
        var id = $(this).data('id');
        if(id) {
            var size = sizes.find(s => s.id == id);
            if(size) {
                $('#fee_id').val(size.id);
                $('#fee_name').val(size.name);
                $('#category').val(size.category || '');
                $('#order_by').val(size.order_by || 0);
                $('#status').val(size.status);
                
                // Update form title
                $('.card-header h4').text('Edit Size');
                $('button[type="submit"]').text('Update Size');
            }
        }
    });

    // Reset form
    function resetForm() {
        $('#fee_id, #fee_name, #category, #order_by').val('');
        $('#status').val('1');
        $('.card-header h4').text('Add Size');
        $('button[type="submit"]').text('Add Size');
    }

    // Filter sizes by category
    function filterSizes(category) {
        const rows = document.querySelectorAll('#sizesTable tbody tr');
        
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

    // Auto-suggest based on category selection
    $('#category').change(function() {
        const category = $(this).val();
        const suggestions = {
            'clothing': ['XS', 'S', 'M', 'L', 'XL', 'XXL', 'XXXL'],
            'mobile': ['iPhone 12', 'iPhone 13', 'iPhone 14', 'Samsung S21', 'Samsung S22'],
            'mug': ['11 oz', '15 oz', '20 oz'],
            'frame': ['4x6 inches', '5x7 inches', '8x10 inches', '11x14 inches'],
            'poster': ['A4', 'A3', 'A2', '12x18 inches', '18x24 inches']
        };
        
        if (suggestions[category] && !$('#fee_name').val()) {
            // Could show suggestions in a dropdown or tooltip
            console.log('Suggestions for ' + category + ':', suggestions[category]);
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