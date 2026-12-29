@extends('layout.app')
@section('title'){{('Create Category')}}@endsection

@section('admins')
<div class="row">
    <div class="col-md-12">
        <div class="card card-orange-outline">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4>{{ isset($editData) ? 'Edit Sub Category' : 'Create Sub Category' }}</h4>
                                    <a href="{{ route('subcategories') }}" class="btn btn-secondary"> List</a>

            </div>
              <form action="{{ route('subcategories.add', $editData->id ?? '') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="card-body row">

                    {{-- Parent Category --}}
                    <div class="col-md-6 mb-2">
                        <label>Parent Category</label>
                        <select name="category_id" class="form-control">
                            <option value="">-- Select Category --</option>
                            @foreach($parentCategories as $parent)
                                <option value="{{ $parent->id }}" {{ old('category_id', $editData->category_id ?? '') == $parent->id ? 'selected' : '' }}>
                                    {{ $parent->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    {{-- Name --}}
                    <div class="col-md-6 mb-2">
                        <label>Name</label>
                        <input type="text" placeholder="Name" name="name" class="form-control" value="{{ old('name', $editData->name ?? '') }}">
                        @error('name') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    {{-- Description --}}
                    <div class="col-md-13 mb-2">
                        <label>Description</label>
                        <textarea name="description" placeholder="Description" class="form-control">{{ old('description', $editData->description ?? '') }}</textarea>
                        @error('description') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    {{-- Url Key --}}
                    <div class="col-md-3 mb-2">
                        <label>URL Key</label>
                        <input type="text" name="url_key" placeholder="URL Key" class="form-control" value="{{ old('url_key', $editData->url_key ?? '') }}">
                        @error('url_key') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    {{-- Icon --}}
                    <div class="col-md-3 mb-2">
                        <label>Icon</label>
                        <input type="file" name="icon"  class="form-control">
                        @if(isset($editData->icon)) <img src="{{ url('uploads/category/'.$editData->icon) }}" height="40"> @endif
                    </div>

                    {{-- Desktop Image --}}
                    <div class="col-md-3 mb-2">
                        <label>Desktop Image</label>
                        <input type="file" name="desktop_image" class="form-control">
                        @if(isset($editData->desktop_image)) <img src="{{ url('uploads/category/'.$editData->desktop_image) }}" height="40"> @endif
                    </div>

                    {{-- Mobile Image --}}
                    <div class="col-md-3 mb-2">
                        <label>Mobile Image</label>
                        <input type="file" name="mobile_image" class="form-control">
                        @if(isset($editData->mobile_image)) <img src="{{ url('uploads/category/'.$editData->mobile_image) }}" height="40"> @endif
                    </div>

                    {{-- Status --}}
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
