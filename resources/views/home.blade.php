@extends('app')

@section('title', 'Welcome to BidPro - Professional Bidding Platform')

@section('content')

{{-- Hero Section --}}
<div class="hero-section text-center text-white d-flex align-items-center" 
     style="background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.6)), url('{{ asset('https://bidbeacon.com/wp-content/uploads/10-Auction-Mistakes-Hero.jpeg') }}') center/cover no-repeat; height: 70vh;">
    <div class="container">
        <h1 class="display-3 fw-bold">BidPro Auctions</h1>
        <p class="lead">Discover, bid, and win exclusive items with live updates and secure transactions.</p>
        <a href="{{ route('items.index') }}" class="btn btn-warning btn-lg px-4 mt-3 shadow">🔥 Start Bidding Now</a>
    </div>
</div>

{{-- Features --}}
<section class="container py-5">
    <div class="row text-center g-4">
        <div class="col-md-4">
            <div class="p-4 shadow rounded-3 h-100 bg-light">
                <h3>📦 Wide Range of Items</h3>
                <p>From antiques to gadgets, explore a marketplace full of opportunities.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="p-4 shadow rounded-3 h-100 bg-light">
                <h3>🔒 Secure Bidding</h3>
                <p>Robust security ensures your bids and payments are always safe.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="p-4 shadow rounded-3 h-100 bg-light">
                <h3>⚡ Real-Time Updates</h3>
                <p>Stay informed with live notifications and countdown timers.</p>
            </div>
        </div>
    </div>
</section>

{{-- Featured Auctions --}}
<div class="container py-5">
    <h2 class="mb-4 text-primary fw-bold">🔥 Featured Auctions</h2>
    <div class="row g-4">
        @forelse ($featured as $item)
            @include('partials.item-card', ['item' => $item])
        @empty
            <p>No featured auctions available right now.</p>
        @endforelse
    </div>

    {{-- Ending Soon --}}
    <h2 class="mt-5 mb-4 text-danger fw-bold">⏰ Ending Soon</h2>
    <div class="row g-4">
        @forelse ($endingSoon as $item)
            @include('partials.item-card', ['item' => $item])
        @empty
            <p>No auctions ending soon.</p>
        @endforelse
    </div>

    {{-- Newest --}}
    <h2 class="mt-5 mb-4 text-success fw-bold">🆕 Newest Auctions</h2>
    <div class="row g-4">
        @forelse ($newest as $item)
            @include('partials.item-card', ['item' => $item])
        @empty
            <p>No new auctions available yet.</p>
        @endforelse
    </div>
</div>

{{-- Call to Action --}}
<div class="cta-section text-center text-white py-5 mt-5" 
     style="background: linear-gradient(45deg, #0066ff, #00cc99);">
    <div class="container">
        <h2 class="fw-bold mb-3">Ready to Start Bidding?</h2>
        <p class="lead mb-4">Join thousands of bidders and win your dream items today!</p>
         {{--  <a href="{{ route('register') }}" class="btn btn-light btn-lg px-5">🚀 Create an Account</a>  --}}
    </div>
</div>

@endsection
