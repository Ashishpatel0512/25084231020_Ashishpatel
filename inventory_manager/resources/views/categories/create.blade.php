@extends('layouts.app')
@section('content')
<div class="page-header">
    <h4><i class="fas fa-plus me-2" style="color:#11998e;"></i>Add New Category</h4>
    <a href="{{ route('categories.index') }}" class="btn btn-outline-secondary btn-sm"><i class="fas fa-arrow-left me-1"></i> Back</a>
</div>
<div class="card">
    <div class="card-header-green"><h6><i class="fas fa-tag me-2"></i>Category Information</h6></div>
    <div class="card-body p-4">
        <form action="{{ route('categories.store') }}" method="POST">
            @csrf
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Category Name <span class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" placeholder="e.g. Electronics">
                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Description</label>
                    <input type="text" name="description" class="form-control" value="{{ old('description') }}" placeholder="Optional">
                </div>
            </div>
            <hr>
            <button type="submit" class="btn btn-primary px-4"><i class="fas fa-save me-2"></i>Save Category</button>
            <a href="{{ route('categories.index') }}" class="btn btn-outline-secondary ms-2 px-4">Cancel</a>
        </form>
    </div>
</div>
@endsection
