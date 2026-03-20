@extends('layouts.app')
@section('content')
<div class="page-header">
    <h4><i class="fas fa-box me-2" style="color:#11998e;"></i>Product Details</h4>
    <div class="d-flex gap-2">
        <a href="{{ route('products.edit',$product) }}" class="btn btn-warning btn-sm text-white px-3"><i class="fas fa-edit me-1"></i> Edit</a>
        <a href="{{ route('products.index') }}" class="btn btn-outline-secondary btn-sm px-3"><i class="fas fa-arrow-left me-1"></i> Back</a>
    </div>
</div>
@if($product->isLowStock())
<div class="alert alert-warning mb-4">
    <i class="fas fa-exclamation-triangle me-2"></i><strong>Low Stock Warning!</strong> Only <strong>{{ $product->quantity }}</strong> units left. Alert threshold is {{ $product->low_stock_alert }} units.
</div>
@endif
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header-green"><h6><i class="fas fa-info-circle me-2"></i>{{ $product->name }}</h6></div>
            <div class="card-body p-4">
                <div class="row">
                    <div class="col-sm-6 mb-3">
                        <p class="text-muted mb-1" style="font-size:11px;text-transform:uppercase;">Product Name</p>
                        <p class="fw-semibold mb-0">{{ $product->name }}</p>
                    </div>
                    <div class="col-sm-6 mb-3">
                        <p class="text-muted mb-1" style="font-size:11px;text-transform:uppercase;">SKU</p>
                        <code>{{ $product->sku }}</code>
                    </div>
                    <div class="col-sm-6 mb-3">
                        <p class="text-muted mb-1" style="font-size:11px;text-transform:uppercase;">Category</p>
                        <span class="badge bg-secondary">{{ $product->category->name }}</span>
                    </div>
                    <div class="col-sm-6 mb-3">
                        <p class="text-muted mb-1" style="font-size:11px;text-transform:uppercase;">Price</p>
                        <p class="fw-semibold mb-0 text-success">₹{{ number_format($product->price,2) }}</p>
                    </div>
                    <div class="col-sm-6 mb-3">
                        <p class="text-muted mb-1" style="font-size:11px;text-transform:uppercase;">Quantity</p>
                        <p class="fw-semibold mb-0 {{ $product->isLowStock()?'text-danger':'text-success' }}">{{ $product->quantity }} units</p>
                    </div>
                    <div class="col-sm-6 mb-3">
                        <p class="text-muted mb-1" style="font-size:11px;text-transform:uppercase;">Total Value</p>
                        <p class="fw-semibold mb-0">₹{{ number_format($product->price * $product->quantity,2) }}</p>
                    </div>
                    <div class="col-sm-6 mb-3">
                        <p class="text-muted mb-1" style="font-size:11px;text-transform:uppercase;">Status</p>
                        <span class="badge {{ $product->status==='active'?'bg-success':'bg-danger' }}">{{ ucfirst($product->status) }}</span>
                    </div>
                    <div class="col-sm-6 mb-3">
                        <p class="text-muted mb-1" style="font-size:11px;text-transform:uppercase;">Added On</p>
                        <p class="fw-semibold mb-0">{{ $product->created_at->format('d M Y') }}</p>
                    </div>
                    @if($product->description)
                    <div class="col-12 mb-3">
                        <p class="text-muted mb-1" style="font-size:11px;text-transform:uppercase;">Description</p>
                        <p class="mb-0">{{ $product->description }}</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-center">
            <div class="card-body p-4">
                <div style="width:80px;height:80px;background:linear-gradient(135deg,#11998e,#38ef7d);border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 15px;">
                    <i class="fas fa-box fa-2x text-white"></i>
                </div>
                <h5 class="fw-bold mb-1">{{ $product->name }}</h5>
                <p class="text-muted mb-1" style="font-size:14px;">{{ $product->category->name }}</p>
                <p class="fw-bold text-success mb-3">₹{{ number_format($product->price,2) }}</p>
                <hr>
                <div class="d-grid gap-2">
                    <a href="{{ route('products.edit',$product) }}" class="btn btn-warning text-white"><i class="fas fa-edit me-2"></i>Edit Product</a>
                    <form action="{{ route('products.destroy',$product) }}" method="POST" onsubmit="return confirm('Delete {{ $product->name }}?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-danger w-100"><i class="fas fa-trash me-2"></i>Delete</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
