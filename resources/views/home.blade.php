@extends('layout')

@section('content')
<div class="text-center mt-5">
    <h1 class="fw-bold">Selamat Datang di GreenStore</h1>
    <p class="text-muted">Kami menyediakan produk ramah lingkungan untuk kehidupan berkelanjutan.</p>
    <a href="{{ route('produk') }}" class="btn btn-success mt-3">Lihat Produk</a>
</div>
@endsection
