<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>@yield('title', 'Bidding System')</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <style>
    body {
      background: linear-gradient(120deg, #f0f4f8, #d9e2ec);
      min-height: 100vh;
      color: #1f2937;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    /* Navbar */
    nav.navbar {
      background-color: #0d47a1;
    }
    nav.navbar a.nav-link {
      color: #e3f2fd;
      font-weight: 600;
      transition: color 0.3s;
    }
    nav.navbar a.nav-link:hover,
    nav.navbar a.nav-link.active {
      color: #ffc107;
    }
    nav.navbar .navbar-brand {
      font-weight: 700;
      color: #ffc107;
      font-size: 1.5rem;
      letter-spacing: 1px;
    }
    nav.navbar .navbar-toggler {
      border-color: #ffc107;
      color: #ffc107;
    }
    /* Search Box */
    .search-box input { 
      border-radius: 30px; 
      padding: 0.6rem 1.2rem; 
    }
    .search-box button { 
      border-radius: 30px; 
      padding: 0.6rem 1.5rem; 
    }
    /* Hero */
    .hero {
      padding: 6rem 1rem 4rem;
      text-align: center;
      background: linear-gradient(135deg, #42a5f5, #478ed1);
      color: #FFFF00;
      border-radius: 12px;
      margin-bottom: 4rem;
      box-shadow: 0 10px 20px rgba(33, 150, 243, 0.4);
      background-image: url('https://bidbeacon.com/wp-content/uploads/10-Auction-Mistakes-Hero.jpeg');
      background-size: cover;
      background-position: center;
      background-repeat: no-repeat;
    }
    .hero h1 {
      font-size: 3rem;
      font-weight: 900;
      letter-spacing: 2px;
      margin-bottom: 1rem;
    }
    .hero p {
      font-size: 1.25rem;
      margin-bottom: 2.5rem;
      max-width: 600px;
      margin-left: auto;
      margin-right: auto;
    }
    /* Features Section */
    .features { margin-bottom: 5rem; }
    .feature-card {
      background: white;
      border-radius: 12px;
      padding: 2rem 1.5rem;
      box-shadow: 0 5px 15px rgb(0 0 0 / 0.1);
      transition: transform 0.3s;
      height: 100%;
      text-align: center;
    }
    .feature-card:hover {
      transform: translateY(-10px);
      box-shadow: 0 15px 25px rgb(0 0 0 / 0.15);
    }
    .feature-card h3 {
      color: #0d47a1;
      margin-bottom: 1rem;
      font-weight: 700;
    }
    /* Countdown */
    .countdown { font-size: 0.9rem; font-weight: bold; color: #dc3545; }
    /* Footer */
    footer {
      background-color: #0d47a1;
      color: #e3f2fd;
      padding: 2rem 0;
      font-size: 0.9rem;
    }
    footer a {
      color: #ffc107;
      text-decoration: none;
      margin: 0 0.5rem;
      transition: color 0.3s;
    }
    footer a:hover {
      color: white;
      text-decoration: underline;
    }
  </style>
</head>
<body>
<nav class="navbar navbar-expand-lg">
  <div class="container">
    <a class="navbar-brand" href="{{ route('home') }}">BidPro</a>
    <button
      class="navbar-toggler"
      type="button"
      data-bs-toggle="collapse"
      data-bs-target="#navMenu"
      aria-controls="navMenu"
      aria-expanded="false"
      aria-label="Toggle navigation"
    >
      <span class="navbar-toggler-icon" style="color:#ffc107;">&#9776;</span>
    </button>
    <div class="collapse navbar-collapse" id="navMenu">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item"><a class="nav-link {{ request()->is('home') ? 'active' : '' }}" href="{{ route('home') }}">Home</a></li>
        <li class="nav-item"><a class="nav-link {{ request()->is('items*') ? 'active' : '' }}" href="{{ route('items.index') }}">Items</a></li>
        <li class="nav-item"><a class="nav-link {{ request()->is('about') ? 'active' : '' }}" href="{{ url('/about') }}">About Us</a></li>
        <li class="nav-item"><a class="nav-link {{ request()->is('contact') ? 'active' : '' }}" href="{{ url('/contact') }}">Contact</a></li>
        <li class="nav-item"><a class="nav-link {{ request()->is('faq') ? 'active' : '' }}" href="{{ url('/faq') }}">FAQ</a></li>
      </ul>
      {{-- Search Form --}}
      <form action="{{ route('items.index') }}" method="get" class="d-flex search-box">
        <input class="form-control me-2" type="search" name="q" placeholder="Search items..." value="{{ request('q') }}">
        <button class="btn btn-warning" type="submit">Search</button>
      </form>
    </div>
  </div>
</nav>

<div class="container mt-5">
  {{-- Success message --}}
  @if (session('success'))
    <div class="alert alert-success alert-dismissible fade show my-3" role="alert">
      {{ session('success') }}
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
  @endif

  @yield('content')
</div>

<footer class="text-center">
  <div>&copy; {{ date('Y') }} BidPro. All rights reserved.</div>
  <div>
    <a href="https://twitter.com" target="_blank" rel="noopener">Twitter</a> |
    <a href="https://facebook.com" target="_blank" rel="noopener">Facebook</a> |
    <a href="https://linkedin.com" target="_blank" rel="noopener">LinkedIn</a>
  </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

{{-- Countdown script --}}
@stack('scripts')
<script>
document.querySelectorAll('.countdown').forEach(function(el) {
    let end = new Date(el.dataset.time).getTime();
    function update() {
        let now = new Date().getTime();
        let diff = end - now;
        if (diff <= 0) {
            el.innerText = "Auction Ended";
            return;
        }
        let h = Math.floor(diff / (1000*60*60));
        let m = Math.floor((diff % (1000*60*60)) / (1000*60));
        let s = Math.floor((diff % (1000*60)) / 1000);
        el.innerText = `Ends in ${h}h ${m}m ${s}s`;
        setTimeout(update, 1000);
    }
    update();
});
</script>
</body>
</html>
