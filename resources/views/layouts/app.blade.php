<!DOCTYPE html>
<html>
<head>
    <title>Perpustakaan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-dark bg-dark px-3">
    <span class="navbar-brand">📚 Perpustakaan</span>
    <div>
        <a href="{{ route('anggota.index') }}" class="btn btn-light btn-sm">Anggota</a>
        <a href="{{ route('petugas.index') }}" class="btn btn-light btn-sm">Petugas</a>
        <a href="/books" class="btn btn-light btn-sm">Buku</a>
        <a href="/categories" class="btn btn-light btn-sm">Kategori</a>
        <a href="/racks" class="btn btn-light btn-sm">Rak</a>
    </div>
</nav>

@if(session('error'))
    <div style="color:red; margin:10px 0;">
        {{ session('error') }}
    </div>
@endif

<div class="container mt-4">
    @yield('content')
</div>

</body>
</html>