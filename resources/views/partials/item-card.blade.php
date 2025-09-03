
<div class="col-md-4">
    <div class="card h-100 shadow-sm">
        @if($item->image_path)
            <img src="{{ asset($item->image_path) }}" class="card-img-top" alt="{{ $item->title }}">
        @else
            <img src="https://picsum.photos/600/400?random={{ $item->id }}" class="card-img-top" alt="{{ $item->title }}">
        @endif
        <div class="card-body d-flex flex-column">
            <h5 class="card-title">{{ $item->title }}</h5>
            <p class="text-truncate">{{ $item->description }}</p>
            <p><strong>{{ number_format($item->current_price ?? $item->starting_price, 2) }}</strong> BDT</p>
            @if($item->ends_at)
                <p class="countdown" data-time="{{ $item->ends_at->toIso8601String() }}"></p>
            @endif
            <a href="{{ route('items.show', $item) }}" class="btn btn-primary mt-auto">View & Bid</a>
        </div>
    </div>
</div>
