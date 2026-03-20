@extends('layouts.app')
@section('content')
<div class="text-center py-5">
    <div style="font-size:7rem;font-weight:800;background:linear-gradient(135deg,#11998e,#38ef7d);-webkit-background-clip:text;-webkit-text-fill-color:transparent;line-height:1;">404</div>
    <h3 class="fw-bold mt-2 mb-2">Page Not Found</h3>
    <p class="text-muted mb-4">The page you are looking for does not exist.</p>
    <a href="{{ url('/dashboard') }}" class="btn btn-primary px-5"><i class="fas fa-home me-2"></i>Go to Dashboard</a>
</div>
@endsection
