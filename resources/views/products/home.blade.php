@extends('layouts.app')

@section('content')
<div class="text-center mb-5">
    <h1 class="fw-bold">Welcome to My Marketplace</h1>
    <p class="lead">Discover gadgets, laptops, and accessories at the best price.</p>
</div>
<div class="mb-3">
    <label for="image" class="form-label">Product Image</label>
    <input type="file" class="form-control" name="image">
</div>
<div class="row">
    @forelse($featured as $product)
        <div class="col-md-4 mb-4">
            <div class="card h-100 shadow-sm">
                @if(!empty($product['image']))
                    <img src="{{ asset('storage/' . $product['image']) }}" class="card-img-top" alt="{{ $product['name'] }}">
                @else
                    <img src="https://via.placeholder.com/300x200" class="card-img-top" alt="No image">
                @endif
                <div class="card-body text-center">
                    <h5 class="card-title">{{ $product['name'] }}</h5>
                    <p class="card-text fw-bold text-primary">₱{{ number_format($product['price'], 2) }}</p>
                    <a href="{{ route('products.index') }}" class="btn btn-outline-primary">View More</a>
                </div>
            </div>
        </div>
    @empty
        <p class="text-center text-muted">No products yet. <a href="{{ route('products.create') }}">Add one?</a></p>
    @endforelse
</div>
@endsection