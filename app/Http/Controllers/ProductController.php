<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProductController extends Controller
{
    private $products = [
        [
            'id' => 1,
            'name' => 'Alat-Alat Makan Ramah Lingkungan',
            'price' => 65000,
            'image' => 'eco-friendly-tableware.jpg',
            'description' => 'Satu set alat makan yang terbuat dari bahan alami seperti kayu dan bambu.',
        ],
        [
            'id' => 2,
            'name' => 'Tumbler Stainless',
            'price' => 35000,
            'image' => 'stainless-tumbler.jpg',
            'description' => 'Tumbler stainless steel yang cocok untuk anda yang sedang beraktivitas dimana pun tetapi tetap ingat terhadap lingkungan.',
        ],
    ];

    public function index()
    {
        return view('produk', ['products' => $this->products]);
    }

    public function show($id)
    {
        $product = collect($this->products)->firstWhere('id', (int)$id);
        if (!$product) {
            abort(404);
        }
        return view('produk_detail', ['product' => $product]);
    }
}
