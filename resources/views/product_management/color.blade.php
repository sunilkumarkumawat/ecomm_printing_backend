@extends('layout.app')
@section('title'){{('Color Management')}}@endsection

@section('admins')
<div class="row">
    <div class="col-md-4">
        <div class="card card-orange-outline">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="mb-0">{{ isset($editData) ? 'Edit Color' : 'Add Color' }}</h4>
            </div>
            <form action="{{ route('color') }}" method="POST" id="colorForm">
                @csrf
                <div class="card-body">
                    <input type="hidden" name="fee_id" id="fee_id">

                    <div class="row">
                        <div class="col-md-12 mb-2">
                            <label for="name">Color Name <span class="text-danger">*</span></label>
                            <input type="text" id="fee_name" name="name" class="form-control" 
                                   placeholder="e.g. Red, Blue, Forest Green" required>
                            <small class="text-muted">Enter color name (will be displayed to customers)</small>
                            @error('name')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="col-md-12 mb-2">
                            <label for="hex_code">Color Code (Optional)</label>
                            <div class="input-group">
                                <input type="color" id="color_picker" class="form-control form-control-color" 
                                       value="#000000" title="Choose color">
                                <input type="text" name="hex_code" id="hex_code" class="form-control" 
                                       placeholder="#FF0000" pattern="^#[0-9A-Fa-f]{6}$">
                            </div>
                            <small class="text-muted">Hex color code for accurate color representation</small>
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

                        <div class="col-md-12 mb-2">
                            <label>Color Preview</label>
                            <div class="d-flex align-items-center">
                                <div id="color_preview" class="border rounded me-2" 
                                     style="width: 40px; height: 40px; background-color: #000000;"></div>
                                <span id="color_name_preview" class="text-muted">Color preview will appear here</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer text-center">
                    <button type="submit" class="btn btn-primary">{{ isset($editData) ? 'Update Color' : 'Add Color' }}</button>
                    <button type="button" class="btn btn-secondary" onclick="resetForm()">Reset</button>
                </div>
            </form>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card card-orange-outline">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="mb-0">Color Management</h4>
                <div class="d-flex align-items-center">
                    <span class="badge bg-info me-2">Total: {{ $feePlans->count() }}</span>
                    <span class="badge bg-success">Active: {{ $feePlans->where('status', 1)->count() }}</span>
                </div>
            </div>
            <div class="card-body table-responsive">
                <table class="table table-bordered table-striped" id="colorsTable">
                    <thead class="table-dark">
                        <tr>
                            <th>SR</th>
                            <th>Color</th>
                            <th>Name</th>
                            <th>Code</th>
                            <th>Order</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($feePlans->sortBy('order_by') as $key => $color)
                        <tr>
                            <td>{{ $key+1 }}</td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="color-swatch border rounded me-2" 
                                         style="width: 30px; height: 30px; background-color: {{ $color->hex_code ?? '#CCCCCC' }};"></div>
                                </div>
                            </td>
                            <td>
                                <strong>{{ $color->name }}</strong>
                                @if($color->hex_code)
                                    <br><small class="text-muted">{{ $color->hex_code }}</small>
                                @endif
                            </td>
                            <td>
                                @if($color->hex_code)
                                    <code>{{ $color->hex_code }}</code>
                                @else
                                    <span class="text-muted">Not set</span>
                                @endif
                            </td>
                            <td>
                                <span class="badge bg-secondary">{{ $color->order_by ?? 0 }}</span>
                            </td>
                            <td>
                                @if($color->status)
                                    <span class="badge bg-success">Active</span>
                                @else
                                    <span class="badge bg-danger">Inactive</span>
                                @endif
                            </td>
                            <td>
                                <div class="btn-group" role="group">
                                    <button type="button" class="btn btn-sm btn-outline-primary color_edit" 
                                            data-id="{{ $color->id }}" title="Edit Color">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M16.7574 2.99678L9.29145 10.4627L9.29886 14.7099L13.537 14.7024L21 7.23943V19.9968C21 20.5491 20.5523 20.9968 20 20.9968H4C3.44772 20.9968 3 20.5491 3 19.9968V3.99678C3 3.4445 3.44772 2.99678 4 2.99678H16.7574ZM20.4853 2.09729L21.8995 3.5115L12.7071 12.7039L11.2954 12.7064L11.2929 11.2897L20.4853 2.09729Z"></path>
                                        </svg>
                                    </button>
                                    <a href="{{ route('color.delete', $color->id) }}" 
                                       onclick="return confirm('Are you sure you want to delete this color?');"
                                       class="btn btn-sm btn-outline-danger" title="Delete Color">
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
                        <h5 class="text-muted">No Colors Found</h5>
                        <p class="text-muted">Start by adding your first product color</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<script>
    var colors = @json($feePlans);

    // Edit color functionality
    $(document).on('click', '.color_edit', function() {
        var id = $(this).data('id');
        if(id) {
            var color = colors.find(c => c.id == id);
            if(color) {
                $('#fee_id').val(color.id);
                $('#fee_name').val(color.name);
                $('#hex_code').val(color.hex_code || '');
                $('#color_picker').val(color.hex_code || '#000000');
                $('#order_by').val(color.order_by || 0);
                $('#status').val(color.status);
                
                // Update preview
                updateColorPreview(color.hex_code || '#000000', color.name);
                
                // Update form title
                $('.card-header h4').text('Edit Color');
                $('button[type="submit"]').text('Update Color');
            }
        }
    });

    // Reset form
    function resetForm() {
        $('#fee_id, #fee_name, #hex_code, #order_by').val('');
        $('#status').val('1');
        $('#color_picker').val('#000000');
        updateColorPreview('#000000', '');
        $('.card-header h4').text('Add Color');
        $('button[type="submit"]').text('Add Color');
    }

    // Color picker and hex code sync
    $('#color_picker').on('input', function() {
        const color = $(this).val();
        $('#hex_code').val(color);
        updateColorPreview(color, $('#fee_name').val());
    });

    $('#hex_code').on('input', function() {
        const color = $(this).val();
        if (/^#[0-9A-Fa-f]{6}$/.test(color)) {
            $('#color_picker').val(color);
            updateColorPreview(color, $('#fee_name').val());
        }
    });

    $('#fee_name').on('input', function() {
        updateColorPreview($('#color_picker').val(), $(this).val());
    });

    // Update color preview
    function updateColorPreview(color, name) {
        $('#color_preview').css('background-color', color);
        $('#color_name_preview').text(name || 'Color preview');
    }

    // Initialize preview
    updateColorPreview('#000000', '');

    // Popular color suggestions
    const popularColors = [
        {name: 'Red', hex: '#FF0000'},
        {name: 'Blue', hex: '#0000FF'},
        {name: 'Green', hex: '#008000'},
        {name: 'Yellow', hex: '#FFFF00'},
        {name: 'Purple', hex: '#800080'},
        {name: 'Orange', hex: '#FFA500'},
        {name: 'Pink', hex: '#FFC0CB'},
        {name: 'Black', hex: '#000000'},
        {name: 'White', hex: '#FFFFFF'},
        {name: 'Gray', hex: '#808080'}
    ];

    // Auto-suggest color codes based on name
    $('#fee_name').on('blur', function() {
        const colorName = $(this).val().toLowerCase();
        const suggestion = popularColors.find(c => c.name.toLowerCase() === colorName);
        
        if (suggestion && !$('#hex_code').val()) {
            $('#hex_code').val(suggestion.hex);
            $('#color_picker').val(suggestion.hex);
            updateColorPreview(suggestion.hex, suggestion.name);
        }
    });
</script>

<style>
    .color-swatch {
        border: 2px solid #dee2e6 !important;
        box-shadow: 0 1px 3px rgba(0,0,0,0.1);
    }
    
    #color_preview {
        border: 2px solid #dee2e6 !important;
        box-shadow: 0 1px 3px rgba(0,0,0,0.1);
    }
    
    .form-control-color {
        width: 60px;
        height: 38px;
        padding: 0;
        border: 1px solid #ced4da;
    }
</style>
@endsection