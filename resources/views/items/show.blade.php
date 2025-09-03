@extends('app') {{-- or layouts.app if that's your base layout --}}

@section('title', $item->title)

@section('content')
<div class="container py-4">
    <a href="{{ route('items.index') }}" class="btn btn-outline-secondary mb-3">&larr; Back to items</a>

    <div class="row g-4">
        {{-- LEFT SIDE: Item Details --}}
        <div class="col-md-6">
            <div class="card">
                @if($item->image_path)
                    <img src="{{ asset($item->image_path) }}" class="card-img-top" alt="{{ $item->title }}">
                @else
                    <img src="https://picsum.photos/800/600?random={{ $item->id }}" class="card-img-top" alt="{{ $item->title }}">
                @endif

                <div class="card-body">
                    <h3 class="card-title">{{ $item->title }}</h3>
                    <p class="text-muted mb-1">
                        Status: <span class="badge bg-success">{{ ucfirst($item->status) }}</span>
                    </p>

                    @if($item->ends_at)
                        <p class="mb-1">Ends at: {{ $item->ends_at->format('M d, Y h:i A') }}</p>
                    @endif

                    <p class="mb-1">Starting Price: 
                        <strong>{{ number_format($item->starting_price, 2) }}</strong>
                    </p>
                    <p class="mb-1">Current Price: 
                        <strong>{{ number_format($item->current_price ?? $item->starting_price, 2) }}</strong>
                    </p>

                    <p class="mt-3">{{ $item->description }}</p>
                </div>
            </div>
        </div>

        {{-- RIGHT SIDE: Bid Form + Recent Bids --}}
        <div class="col-md-6">
            {{-- Flash messages --}}
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach($errors->all() as $e)
                            <li>{{ $e }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Bid Form --}}
            <div class="card">
                <div class="card-header">
                    <strong>Place a Bid</strong>
                </div>
                <div class="card-body">
                    <form action="{{ route('bids.store', $item) }}" method="post" class="vstack gap-3">
                        @csrf

                        @guest
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">Your Name (optional)</label>
                                    <input type="text" name="bidder_name" class="form-control" value="{{ old('bidder_name') }}">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Your Email (optional)</label>
                                    <input type="email" name="bidder_email" class="form-control" value="{{ old('bidder_email') }}">
                                </div>
                            </div>
                        @endguest

                        <label class="form-label">
                            Bid Amount (must be > {{ number_format($item->min_next_bid, 2) }})
                        </label>
                        <input type="number" step="0.01" name="amount" class="form-control" required value="{{ old('amount') }}">

                        <button class="btn btn-primary btn-lg" type="submit">Submit Bid</button>
                    </form>
                </div>
            </div>

            {{-- Recent Bids --}}
            <div class="card mt-4">
                <div class="card-header">
                    <strong>Recent Bids</strong>
                </div>
                <div class="card-body">
                    @forelse($bids as $bid)
                        <div class="d-flex justify-content-between border-bottom py-2">
                            <span>{{ $bid->bidder_name ?? $bid->user->name ?? 'Anonymous' }}</span>
                            <span><strong>{{ number_format($bid->amount, 2) }}</strong></span>
                            <span class="text-muted">{{ $bid->created_at->diffForHumans() }}</span>
                        </div>
                    @empty
                        <p class="text-muted mb-0">No bids yet. Be the first!</p>
                    @endforelse
                </div>
                <div class="card-footer">
                    {{ $bids->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
