@extends('layouts.app')
@section('content')
<div class="page-header">
    <h4><i class="fas fa-edit me-2" style="color:#f7971e;"></i>Edit — {{ $category->name }}</h4>
    <a href="{{ route('categories.index') }}" class="btn btn-outline-secondary btn-sm"><i class="fas fa-arrow-left me-1"></i> Back</a>
</div>
<div class="card">
    <div class="card-body p-4" style="border-top:4px solid #f7971e;border-radius:14px;">
        <form action="{{ route('categories.update',$category) }}" method="POST">
            @csrf @method('PUT')
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Category Name <span class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name',$category->name) }}">
                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Description</label>
                    <input type="text" name="description" class="form-control" value="{{ old('description',$category->description) }}">
                </div>
            </div>
            <hr>
            <button type="submit" class="btn btn-warning text-white px-4"><i class="fas fa-save me-2"></i>Update</button>
            <a href="{{ route('categories.index') }}" class="btn btn-outline-secondary ms-2 px-4">Cancel</a>
        </form>
    </div>
</div>
@endsection
