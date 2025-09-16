<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Produk Lokal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container">
    <a class="navbar-brand" href="{{ route('home') }}">Produk Lokal</a>
    <div class="collapse navbar-collapse">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Home</a></li>
        <li class="nav-item"><a class="nav-link {{ request()->routeIs('product') ? 'active' : '' }}" href="{{ route('product') }}">Product</a></li>
        <li class="nav-item"><a class="nav-link {{ request()->routeIs('AboutMe') ? 'active' : '' }}" href="{{ route('AboutMe') }}">About Me</a></li>
        <li class="nav-item"><a class="nav-link {{ request()->routeIs('Contact') ? 'active' : '' }}" href="{{ route('Contact') }}">Contact</a></li>
      </ul>
    </div>
  </div>
</nav>

<!-- Content -->
<div class="container mt-4">
    @yield('content')
</div>

<footer class="bg-dark text-white text-center p-3 mt-5">
    <p>&copy; 2025 Produk Lokal. All Rights Reserved.</p>
</footer>

</body>
</html>