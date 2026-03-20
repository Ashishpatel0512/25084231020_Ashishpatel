@extends('layouts.app')
@section('content')
<div class="page-header">
    <h4><i class="fas fa-tags me-2" style="color:#11998e;"></i>All Categories</h4>
    <a href="{{ route('categories.create') }}" class="btn btn-primary btn-sm px-3"><i class="fas fa-plus me-1"></i> Add Category</a>
</div>
<div class="card">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead><tr><th>#</th><th>Name</th><th>Description</th><th>Products</th><th>Actions</th></tr></thead>
            <tbody>
                @forelse($categories as $cat)
                <tr>
                    <td>{{ ($categories->currentPage()-1)*$categories->perPage()+$loop->iteration }}</td>
                    <td><i class="fas fa-tag text-success me-1"></i><strong>{{ $cat->name }}</strong></td>
                    <td>{{ $cat->description ?? '—' }}</td>
                    <td><span class="badge bg-primary">{{ $cat->products_count }} products</span></td>
                    <td>
                        <a href="{{ route('categories.edit',$cat) }}" class="btn btn-sm btn-warning text-white"><i class="fas fa-edit"></i></a>
                        <form action="{{ route('categories.destroy',$cat) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="text-center py-5"><i class="fas fa-tags fa-3x text-muted d-block mb-3"></i><p class="text-muted">No categories found.</p><a href="{{ route('categories.create') }}" class="btn btn-primary btn-sm">Add First Category</a></td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
