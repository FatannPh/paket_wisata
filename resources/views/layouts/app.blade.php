<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>{{ $title ?? 'Paket Wisata' }}</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    .hero{
      background: url("{{ asset('storage/hero.jpg') }}") center/cover no-repeat;
      min-height: 320px; border-radius: 16px;
    }
    .card-img-top{ height:180px; object-fit:cover; }
    .rating i{ color:#ffb703; }
    footer{ background:#0f766e; color:#e7fffb; }
  </style>
</head>
<body>
<nav class="navbar navbar-expand-lg bg-white border-bottom sticky-top">
  <div class="container">
    <a class="navbar-brand fw-bold text-teal" href="{{ route('home') }}">PAKET WISATA</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div id="nav" class="collapse navbar-collapse">
      <ul class="navbar-nav me-auto">
        <li class="nav-item"><a class="nav-link" href="{{ route('packages.index') }}">Semua Paket</a></li>
      </ul>
      <ul class="navbar-nav">
        @auth
          <li class="nav-item"><a class="nav-link" href="{{ route('orders.mine') }}">Pesanan Saya</a></li>
          <li class="nav-item">
            <form action="{{ route('logout') }}" method="post">@csrf
              <button class="btn btn-outline-danger btn-sm">Logout</button>
            </form>
          </li>
        @else
          <li class="nav-item"><a class="btn btn-success btn-sm me-2" href="{{ route('login') }}">Login</a></li>
          <li class="nav-item"><a class="btn btn-outline-success btn-sm" href="{{ route('register') }}">Daftar</a></li>
        @endauth
      </ul>
    </div>
  </div>
</nav>

<main class="container my-4">
  @if (session('ok'))
    <div class="alert alert-success">{{ session('ok') }}</div>
  @endif
  @yield('content')
</main>

<footer class="mt-5">
  <div class="container py-4">
    <div class="row">
      <div class="col">© {{ date('Y') }} Paket Wisata</div>
      <div class="col text-end">Bantuan • Syarat • Privasi</div>
    </div>
  </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
