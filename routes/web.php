<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Models\Product;

// READ - Tampilkan semua data produk (beserta fitur pencarian)
Route::get('/', function (Request $request) {
    $keyword = trim($request->query('search', ''));
    if ($keyword !== '') {
        $products = Product::where('name', 'like', "%{$keyword}%")
            ->orWhere('category', 'like', "%{$keyword}%")
            ->orWhere('description', 'like', "%{$keyword}%")
            ->get();
    } else {
        $products = Product::all();
    }
    return view('products.index', compact('products', 'keyword'));
});

// KERANJANG (dipertahankan dari Week 7)
Route::post('/cart/add', function (Request $request) {
    $product = Product::find($request->product_id);
    if ($product) {
        $count = session('cart_count', 0) + 1;
        session(['cart_count' => $count]);
        return redirect('/#produk')->with('notice', $product->name . ' berhasil ditambahkan ke keranjang.');
    }
    return redirect('/#produk');
});

// CREATE - Tampilkan form tambah produk
Route::get('/products/create', function () {
    return view('products.create');
});

// CREATE - Simpan produk baru ke database
Route::post('/products', function (Request $request) {
    Product::create([
        'name' => $request->name,
        'category' => $request->category,
        'description' => $request->description,
        'price' => (int) $request->price,
        'icon' => $request->icon ?: '💊',
    ]);
    return redirect('/#produk')->with('notice', 'Produk berhasil ditambahkan ke database.');
});

// UPDATE - Tampilkan form edit produk
Route::get('/products/{id}/edit', function ($id) {
    $product = Product::findOrFail($id);
    return view('products.edit', compact('product'));
});

// UPDATE - Simpan perubahan produk ke database
Route::put('/products/{id}', function (Request $request, $id) {
    $product = Product::findOrFail($id);
    $product->update([
        'name' => $request->name,
        'category' => $request->category,
        'description' => $request->description,
        'price' => (int) $request->price,
        'icon' => $request->icon ?: '💊',
    ]);
    return redirect('/#produk')->with('notice', 'Produk berhasil diperbarui.');
});

// DELETE - Hapus produk dari database
Route::delete('/products/{id}', function ($id) {
    $product = Product::findOrFail($id);
    $product->delete();
    return redirect('/#produk')->with('notice', 'Produk berhasil dihapus.');
});
