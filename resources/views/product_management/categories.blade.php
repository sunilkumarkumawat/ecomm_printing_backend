@extends('layout.app')
@section('title'){{('Categories')}}@endsection

@section('admins')
<div class="row">
    <div class="col-md-12">
        <div class="card card-orange-outline">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4>Category List</h4>
                <a href="{{ route('categories.add') }}" class="btn btn-sm btn-primary">+ Add New Category</a>
            </div>

            <div class="card-body table-responsive">
                <table class="table table-bordered table-striped">
                    <thead class="table-dark">
                        <tr>
                            <th>SR</th>
                            <th>Name</th>
                            <th>Type</th>
                            <th>Description</th>
                            <th>URL Key</th>
                            <th>Features</th>
                            <th>Images</th>
                            <th>Order</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($categories as $key => $category)
                        <tr>
                            <td>{{ $key+1 }}</td>
                            <td>
                                <strong>{{ $category->name }}</strong>
                                @if($category->category_type)
                                    <br><small class="text-muted">{{ ucwords(str_replace('_', ' ', $category->category_type)) }}</small>
                                @endif
                            </td>
                            <td>
                                @if($category->category_type)
                                    @php
                                        $typeColors = [
                                            'mobile_accessories' => 'primary',
                                            'clothing' => 'success',
                                            'home_decor' => 'warning',
                                            'gifts' => 'info',
                                            'stationery' => 'secondary',
                                            'other' => 'dark'
                                        ];
                                        $color = $typeColors[$category->category_type] ?? 'secondary';
                                    @endphp
                                    <span class="badge bg-{{ $color }}">{{ ucwords(str_replace('_', ' ', $category->category_type)) }}</span>
                                @else
                                    -
                                @endif
                            </td>
                            <td>
                                @if($category->description)
                                    {{ Str::limit($category->description, 50) }}
                                @else
                                    -
                                @endif
                            </td>
                            <td>
                                @if($category->url_key)
                                    <code>{{ $category->url_key }}</code>
                                @else
                                    -
                                @endif
                            </td>
                            <td>
                                @if($category->features)
                                    @php
                                        $features = json_decode($category->features, true) ?? [];
                                    @endphp
                                    @if(count($features) > 0)
                                        @foreach($features as $feature)
                                            <span class="badge bg-light text-dark me-1">{{ ucwords(str_replace('_', ' ', $feature)) }}</span>
                                        @endforeach
                                    @else
                                        -
                                    @endif
                                @else
                                    -
                                @endif
                            </td>
                            <td>
                                <div class="d-flex gap-1">
                                    @if($category->icon)
                                        <img src="{{ url('uploads/category/'.$category->icon) }}" width="30" height="30" class="rounded border" title="Icon">
                                    @endif
                                    @if($category->desktop_image)
                                        <img src="{{ url('uploads/category/'.$category->desktop_image) }}" width="30" height="30" class="rounded border" title="Desktop Banner">
                                    @endif
                                    @if($category->mobile_image)
                                        <img src="{{ url('uploads/category/'.$category->mobile_image) }}" width="30" height="30" class="rounded border" title="Mobile Banner">
                                    @endif
                                    @if(!$category->icon && !$category->desktop_image && !$category->mobile_image)
                                        <span class="text-muted">No Images</span>
                                    @endif
                                </div>
                            </td>
                            <td>
                                <span class="badge bg-secondary">{{ $category->order_by ?? 0 }}</span>
                            </td>
                            <td>
                                @if($category->status)
                                    <span class="badge bg-success">Active</span>
                                @else
                                    <span class="badge bg-danger">Inactive</span>
                                @endif
                            </td>
                            <td>
                                <div class="d-flex gap-1">
                                    <a href="{{ route('categories.add', $category->id) }}" class="btn btn-sm btn-outline-primary" title="Edit">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M16.7574 2.99678L9.29145 10.4627L9.29886 14.7099L13.537 14.7024L21 7.23943V19.9968C21 20.5491 20.5523 20.9968 20 20.9968H4C3.44772 20.9968 3 20.5491 3 19.9968V3.99678C3 3.4445 3.44772 2.99678 4 2.99678H16.7574ZM20.4853 2.09729L21.8995 3.5115L12.7071 12.7039L11.2954 12.7064L11.2929 11.2897L20.4853 2.09729Z"></path>
                                        </svg>
                                    </a>
                                    <a href="{{ route('category.delete', $category->id) }}" 
                                       onclick="return confirm('Are you sure you want to delete this category?')" 
                                       class="btn btn-sm btn-outline-danger" title="Delete">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="16" height="16" fill="currentColor">
                                            <path d="M4 8H20V21C20 21.5523 19.5523 22 19 22H5C4.44772 22 4 21.5523 4 21V8ZM7 5V3C7 2.44772 7.44772 2 8 2H16C16.5523 2 17 2.44772 17 3V5H22V7H2V5H7ZM9 4V5H15V4H9ZM9 12V18H11V12H9ZM13 12V18H15V12H13Z"></path>
                                        </svg>
                                    </a>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>

                @if($categories->count() == 0)
                    <div class="text-center py-4">
                        <div class="mb-3">
                            <svg xmlns="http://www.w3.org/2000/svg" width="64" height="64" fill="currentColor" class="text-muted" viewBox="0 0 16 16">
                                <path d="M9.5 13a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0zm0-5a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0zm0-5a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0z"/>
                            </svg>
                        </div>
                        <h5 class="text-muted">No Categories Found</h5>
                        <p class="text-muted">Start by creating your first product category</p>
                        <a href="{{ route('categories.add') }}" class="btn btn-primary">Create First Category</a>
                    </div>
                @endif
            </div>

        </div>
    </div>
</div>
@endsection
