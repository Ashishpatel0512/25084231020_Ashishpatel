@extends('layouts.app')
@section('content')
<div class="page-header">
    <div>
        <h4><i class="fas fa-chart-pie me-2" style="color:#11998e;"></i>Dashboard</h4>
        <div class="subtitle">Welcome, <strong>{{ Auth::user()->name }}</strong>!
            @if(session('last_visited')) &bull; Last visit: {{ session('last_visited') }} @endif
        </div>
    </div>
    <a href="{{ route('products.create') }}" class="btn btn-primary btn-sm px-3">
        <i class="fas fa-plus me-1"></i> Add Product
    </a>
</div>

<div class="row g-3 mb-4">
    <div class="col-xl-3 col-md-6">
        <div class="stat-card" style="background:linear-gradient(135deg,#11998e,#38ef7d);">
            <i class="fas fa-box stat-icon"></i>
            <div class="stat-number">{{ $totalProducts }}</div>
            <div class="stat-label">Total Products</div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="stat-card" style="background:linear-gradient(135deg,#667eea,#764ba2);">
            <i class="fas fa-tags stat-icon"></i>
            <div class="stat-number">{{ $totalCategories }}</div>
            <div class="stat-label">Categories</div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="stat-card" style="background:linear-gradient(135deg,#f7971e,#ffd200);">
            <i class="fas fa-exclamation-triangle stat-icon"></i>
            <div class="stat-number">{{ $lowStockProducts }}</div>
            <div class="stat-label">Low Stock Items</div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="stat-card" style="background:linear-gradient(135deg,#f953c6,#b91d73);">
            <i class="fas fa-rupee-sign stat-icon"></i>
            <div class="stat-number">₹{{ number_format($totalValue,0) }}</div>
            <div class="stat-label">Total Stock Value</div>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header-green">
                <h6><i class="fas fa-history me-2"></i>Recently Added Products</h6>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead><tr><th>Name</th><th>Category</th><th>Price</th><th>Qty</th><th>Status</th></tr></thead>
                        <tbody>
                            @forelse($recentProducts as $product)
                            <tr class="{{ $product->isLowStock() ? 'low-stock-row':'' }}">
                                <td>
                                    <a href="{{ route('products.show',$product) }}" class="text-decoration-none fw-semibold">{{ $product->name }}</a>
                                    @if($product->isLowStock()) <span class="badge bg-warning text-dark ms-1" style="font-size:10px;">Low Stock</span> @endif
                                </td>
                                <td><span class="badge bg-secondary">{{ $product->category->name }}</span></td>
                                <td>₹{{ number_format($product->price,2) }}</td>
                                <td><strong>{{ $product->quantity }}</strong></td>
                                <td><span class="badge {{ $product->status==='active'?'bg-success':'bg-danger' }}">{{ ucfirst($product->status) }}</span></td>
                            </tr>
                            @empty
                            <tr><td colspan="5" class="text-center py-4 text-muted">No products yet.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card">
            <div class="card-body p-0" style="border-top:4px solid #f7971e;border-radius:14px;">
                <div style="padding:16px 22px;border-bottom:1px solid #f3f4f6;">
                    <h6 class="mb-0 fw-bold" style="color:#f7971e;"><i class="fas fa-exclamation-triangle me-2"></i>Low Stock Alert</h6>
                </div>
                @forelse($lowStockItems as $item)
                <div style="padding:12px 18px;border-bottom:1px solid #f3f4f6;">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="mb-0 fw-semibold" style="font-size:13px;">{{ $item->name }}</p>
                            <small class="text-muted">{{ $item->category->name }}</small>
                        </div>
                        <span class="badge bg-warning text-dark">{{ $item->quantity }} left</span>
                    </div>
                </div>
                @empty
                <div class="text-center py-4">
                    <i class="fas fa-check-circle fa-2x text-success d-block mb-2"></i>
                    <small class="text-muted">All stock levels are good!</small>
                </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
