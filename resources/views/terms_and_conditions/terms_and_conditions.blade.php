@extends('layout.app')
@section('title') Terms & Conditions @endsection

@section('admins')
<div class="container mt-4">

    <h4 class="mb-3">Manage Terms & Conditions</h4>

    <!--@if(session('success'))-->
    <!--    <div class="alert alert-success">{{ session('success') }}</div>-->
    <!--@endif-->

    <form action="{{ route('terms_and_conditions') }}" method="POST">
        @csrf

        <div class="form-group mb-3">
            <label><b>Enter Terms Content:</b></label>
            <textarea name="content" id="editor" rows="10" class="form-control">
                {{ old('content', $term->content ?? '') }}
            </textarea>
        </div>

        <button type="submit" class="btn btn-primary">Save</button>
    </form>
</div>

<script src="https://cdn.ckeditor.com/4.22.1/standard/ckeditor.js"></script>
<script>
CKEDITOR.replace('editor', {
    height: 300,
    versionCheck: false,
    filebrowserUploadUrl: "{{ route('ckeditor.upload') }}?_token={{ csrf_token() }}",
    filebrowserUploadMethod: 'form'
});
</script>
@endsection
