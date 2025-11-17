@extends('layout')

@section('content')
  <div class="card mx-auto" style="max-width: 600px;">
    <img src="{{ asset('images/' . $product['image']) }}" class="card-img-top" alt="{{ $product['name'] }}">
    <div class="card-body">
      <h3 class="card-title">{{ $product['name'] }}</h3>
      <p class="text-success">Rp {{ number_format($product['price'], 0, ',', '.') }}</p>
      <p>{{ $product['description'] }}</p>
      <a href="{{ route('produk') }}" class="btn btn-secondary">Kembali ke Daftar Produk</a>
    </div>
  </div>
@endsection