@extends('layout')

@section('content')
<h2 class="fw-bold mb-3">Tentang Kami 🌱</h2>
<p>
    <b>GreenStore</b> adalah bisnis yang berfokus pada produk ramah lingkungan.
    Kami berkomitmen untuk menyediakan barang-barang yang mendukung gaya hidup berkelanjutan,
    mengurangi limbah plastik, serta mengedukasi masyarakat agar lebih peduli terhadap alam.
</p>

<p><b>Alamat:</b> Jl. Gatot Subroto Barat No. 88, Denpasar, Bali</p>

<h5 class="mt-4">Gambaran Toko Kami</h5>
<img src="{{ asset('images/toko.jpg') }}" alt="Toko Kami" class="img-fluid rounded shadow-sm mb-4" style="max-width: 600px;">

<h5>Tujuan Kami</h5>
<ul>
    <li>Meningkatkan kesadaran masyarakat tentang pentingnya menjaga lingkungan</li>
    <li>Mendukung penggunaan produk ramah lingkungan</li>
    <li>Mengurangi penggunaan plastik sekali pakai</li>
</ul>
@endsection
