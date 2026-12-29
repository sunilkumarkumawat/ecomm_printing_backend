@extends('layout.app')
@section('title'){{('Create Sub Sub Category')}}@endsection

@section('admins')
<div class="row">
    <div class="col-md-12">
        <div class="card card-orange-outline">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4>{{ isset($editData) ? 'Edit Sub Sub Category' : 'Create Sub Sub Category' }}</h4>
                <a href="{{ route('subsubcategories') }}" class="btn btn-secondary"> List</a>
            </div>
            <form action="{{ route('subsubcategories.add', $editData->id ?? '') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="card-body row">

                    <div class="col-md-6 mb-2">
                        <label>Parent Category</label>
                        <select name="category_id" id="category_id" class="form-control">
                            <option value="">-- Select Category --</option>
                            @foreach($parentCategories as $parent)
                                <option value="{{ $parent->id }}" {{ old('category_id', $editData->category_id ?? '') == $parent->id ? 'selected' : '' }}>
                                    {{ $parent->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    <div class="col-md-6 mb-2">
                        <label>Subcategory</label>
                        <select name="subcategory_id" id="subcategory_id" class="form-control" required>
                            <option value="">-- Select Subcategory --</option>
                            @foreach($subcategories as $sub)
                                <option value="{{ $sub->id }}" data-category="{{ $sub->category_id }}" {{ old('subcategory_id', $editData->subcategory_id ?? '') == $sub->id ? 'selected' : '' }}
                                    style="{{ old('category_id', $editData->category_id ?? '') && old('category_id', $editData->category_id ?? '') != $sub->category_id ? 'display:none;' : '' }}">
                                    {{ $sub->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('subcategory_id') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    <div class="col-md-6 mb-2">
                        <label>Name</label>
                        <input type="text" placeholder="Name" name="name" class="form-control" value="{{ old('name', $editData->name ?? '') }}">
                        @error('name') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    <div class="col-md-13 mb-2">
                        <label>Description</label>
                        <textarea name="description" placeholder="Description" class="form-control">{{ old('description', $editData->description ?? '') }}</textarea>
                        @error('description') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    <div class="col-md-12 mb-2">
                        <label>Status</label>
                        <select name="status" class="form-control">
                            <option value="1" {{ old('status', $editData->status ?? '') == '1' ? 'selected' : '' }}>Active</option>
                            <option value="0" {{ old('status', $editData->status ?? '') == '0' ? 'selected' : '' }}>Inactive</option>
                        </select>
                    </div>

                </div>
                <div class="card-footer text-center">
                    <button class="btn btn-primary">Save</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('demo')
<script>
$(document).ready(function() {
    $('#category_id').on('change', function() {
        const categoryId = this.value;
        $('#subcategory_id option').each(function() {
            const optionCategory = $(this).data('category');
            if (!optionCategory) return;
            if (!categoryId || categoryId == optionCategory) {
                $(this).show();
            } else {
                $(this).hide();
            }
        });
        $('#subcategory_id').val('');
    });
});
</script>
@endsection
