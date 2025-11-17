<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>GreenStore - Peduli Lingkungan</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
  <nav class="navbar navbar-expand-lg navbar-dark" style="background-color: #2e7d32;">
    <div class="container">
      <a class="navbar-brand fw-bold" href="{{ route('home') }}">🌿 GreenStore</a>
      <div class="d-flex gap-2">
        <a href="{{ route('home') }}" class="nav-link px-3 py-1 text-white border rounded" style="background-color: #2e7d32;">
          Beranda
        </a>
        <a href="{{ route('produk') }}" class="nav-link px-3 py-1 text-white border rounded" style="background-color: #2e7d32;">
          Daftar Produk
        </a>
        <a href="{{ route('tentang') }}" class="nav-link px-3 py-1 text-white border rounded" style="background-color: #2e7d32;">
          Tentang Kami
        </a>
      </div>
    </div>
  </nav>

  <div class="container my-4">
    @yield('content')
  </div>

  <footer class="text-center py-3 border-top">
    <p class="m-0 text-muted">© 2025 <b>GreenStore</b> - Peduli Lingkungan 🌱</p>
  </footer>
</body>
</html>
