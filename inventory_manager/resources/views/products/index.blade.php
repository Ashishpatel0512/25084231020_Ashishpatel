@extends('layouts.app')
@section('content')

<div class="page-header">
    <h4><i class="fas fa-box me-2" style="color:#11998e;"></i>All Products</h4>
    <a href="{{ route('products.create') }}" class="btn btn-primary btn-sm px-3">
        <i class="fas fa-plus me-1"></i> Add Product
    </a>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>#</th><th>Name</th><th>SKU</th><th>Category</th>
                        <th>Price</th><th>Qty</th><th>Status</th><th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($products as $product)
                    <tr class="{{ $product->isLowStock() ? 'low-stock-row' : '' }}">
                        <td>{{ ($products->currentPage()-1)*$products->perPage()+$loop->iteration }}</td>
                        <td>
                            <strong>{{ $product->name }}</strong>
                            @if($product->isLowStock())
                            <span class="badge bg-warning text-dark ms-1" style="font-size:10px;"><i class="fas fa-exclamation-triangle"></i> Low</span>
                            @endif
                        </td>
                        <td><code>{{ $product->sku }}</code></td>
                        <td><span class="badge bg-secondary">{{ $product->category->name }}</span></td>
                        <td>&#8377;{{ number_format($product->price,2) }}</td>
                        <td><span class="{{ $product->isLowStock()?'text-danger fw-bold':'text-success fw-bold' }}">{{ $product->quantity }}</span></td>
                        <td><span class="badge {{ $product->status==='active'?'bg-success':'bg-danger' }}">{{ ucfirst($product->status) }}</span></td>
                        <td>
                            <a href="{{ route('products.show',$product) }}" class="btn btn-sm btn-info text-white"><i class="fas fa-eye"></i></a>
                            <a href="{{ route('products.edit',$product) }}" class="btn btn-sm btn-warning text-white"><i class="fas fa-edit"></i></a>
                            <form action="{{ route('products.destroy',$product) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="8" class="text-center py-5"><i class="fas fa-box-open fa-3x text-muted d-block mb-3"></i><p class="text-muted mb-3">No products found.</p><a href="{{ route('products.create') }}" class="btn btn-primary btn-sm">Add First Product</a></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if($products->hasPages())
    <div class="card-footer bg-white border-0 py-3 px-4">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
            <small class="text-muted">Showing {{ $products->firstItem() }}&#8211;{{ $products->lastItem() }} of {{ $products->total() }} products</small>
            <nav>
                <ul class="pagination pagination-sm mb-0">
                    @if($products->onFirstPage())
                        <li class="page-item disabled"><span class="page-link">&laquo; Prev</span></li>
                    @else
                        <li class="page-item"><a class="page-link" href="{{ $products->previousPageUrl() }}">&laquo; Prev</a></li>
                    @endif

                    @for($i=1; $i<=$products->lastPage(); $i++)
                        <li class="page-item {{ $products->currentPage()==$i?'active':'' }}">
                            <a class="page-link" href="{{ $products->url($i) }}">{{ $i }}</a>
                        </li>
                    @endfor

                    @if($products->hasMorePages())
                        <li class="page-item"><a class="page-link" href="{{ $products->nextPageUrl() }}">Next &raquo;</a></li>
                    @else
                        <li class="page-item disabled"><span class="page-link">Next &raquo;</span></li>
                    @endif
                </ul>
            </nav>
        </div>
    </div>
    @endif
</div>

<style>
.pagination .page-item.active .page-link{background:linear-gradient(135deg,#11998e,#38ef7d);border-color:#11998e;color:white;}
.pagination .page-link{color:#11998e;border-radius:6px !important;margin:0 2px;}
.pagination .page-link:hover{background:#e8fdf5;color:#0d8a7e;}
.pagination .page-item.disabled .page-link{color:#adb5bd;}
</style>

@endsection
