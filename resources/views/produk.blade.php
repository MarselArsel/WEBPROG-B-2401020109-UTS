@extends('layout')

@section('content')
  <h2>Daftar Produk Ramah Lingkungan</h2>
  <div class="row">
    @foreach($products as $product)
      <div class="col-md-4 mb-4">
        <div class="card">
          <img src="{{ asset('images/' . $product['image']) }}" class="card-img-top" alt="{{ $product['name'] }}">
          <div class="card-body">
            <h5 class="card-title">{{ $product['name'] }}</h5>
            <p class="text-success">Rp {{ number_format($product['price'], 0, ',', '.') }}</p>
            <a href="{{ route('produk.show', $product['id']) }}" class="btn btn-outline-success btn-sm">Lihat Detail</a>
          </div>
        </div>
      </div>
    @endforeach
  </div>
@endsection