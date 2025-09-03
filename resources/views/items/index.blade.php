@extends('app') {{-- or layouts.app --}}

@section('title', 'Items')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="mb-0">Items Available for Auction</h2>
        <form action="{{ route('items.index') }}" method="get" class="d-flex" role="search">
            <input class="form-control me-2" type="search" name="q" placeholder="Search items..." value="{{ $q ?? '' }}">
            <button class="btn btn-outline-primary" type="submit">Search</button>
        </form>
    </div>

    <div class="row g-4">
        @forelse ($items as $item)
        <div class="col-md-4">
            <div class="card h-100">
                @if($item->image_path)
                    <img src="{{ asset($item->image_path) }}" class="card-img-top" alt="{{ $item->title }}">
                @else
                    <img src="https://picsum.photos/600/400?random={{ $item->id }}" class="card-img-top" alt="{{ $item->title }}">
                @endif
                <div class="card-body d-flex flex-column">
                    <h5 class="card-title">{{ $item->title }}</h5>
                    <p class="card-text text-truncate">{{ $item->description }}</p>
                    <div class="mt-auto">
                        <p class="mb-1">
                            <small class="text-muted">Current:</small>
                            <strong>${{ number_format($item->current_price ?? $item->starting_price, 2) }}</strong>
                        </p>
                        @if($item->ends_at)
                            <p class="mb-2"><small class="text-muted">Ends:</small> {{ $item->ends_at->diffForHumans() }}</p>
                        @endif
                        <a href="{{ route('items.show', $item) }}" class="btn btn-primary w-100">View & Bid</a>
                    </div>
                </div>
            </div>
        </div>
        @empty
            <div class="col-12"><p class="text-muted">No items yet.</p></div>
        @endforelse
    </div>

    <div class="mt-4">
        {{ $items->links() }}
    </div>
</div>
@endsection
