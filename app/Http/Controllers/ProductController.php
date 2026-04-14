<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    
   public function index(Request $request)
{
    $query = Product::query();

    // A-Z
    if ($request->sort == 'az') {
        $query->orderBy('name');
    }

    // price
    if ($request->min_price) {
        $query->where('price', '>=', $request->min_price);
    }

    if ($request->max_price) {
        $query->where('price', '<=', $request->max_price);
    }

    // stock
    if ($request->min_stock) {
        $query->where('stock', '>=', $request->min_stock);
    }

    if ($request->max_stock) {
        $query->where('stock', '<=', $request->max_stock);
    }

    // tanggal
    if ($request->date) {
        $query->whereDate('created_at', $request->date);
    }


    $products = $query->paginate(5);

    return view('product', compact('products'));
}

  public function store(Request $request)
{
    if (auth()->user()->role != 'admin') {
        abort(403);
    }

    $request->validate([
        'name' => 'required',
        'price' => 'required|numeric|min:0',
        'stock' => 'required|integer|min:0',
        'image' => 'required|image|mimes:jpg,jpeg,png|max:2048'
    ]);

    $imagePath = $request->file('image')->store('products', 'public');

    $today = date('dmY');
    $count = Product::whereDate('created_at', now())->count() + 1;
    $number = str_pad($count, 4, '0', STR_PAD_LEFT);
    $sku = 'SKU-' . $today . $number;

    Product::create([
        'sku' => $sku, // WAJIB
        'name' => $request->name,
        'price' => $request->price,
        'stock' => $request->stock,
        'image' => $imagePath,
        'user_id' => auth()->id()
    ]);

    return redirect('/product')->with('success', 'Produk berhasil ditambahkan');
}
    public function show($id)
    {
        return Product::findOrFail($id);
    }

  public function update(Request $request, $id)
{
    if (auth()->user()->role != 'admin') {
        abort(403);
    }

    $product = Product::findOrFail($id);

    // Perhatikan: price dihapus dari required karena tidak ada di modal
    // stock ditambahkan karena ada di modal
    $request->validate([
        'name' => 'required',
        'stock' => 'required|integer|min:0', 
        'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
    ]);

    // Masukkan stock ke dalam data yang akan diupdate
    $data = [
        'name' => $request->name,
        'stock' => $request->stock,
    ];

    // Jika kamu juga ingin mengupdate price (pastikan ada inputnya di modal)
    if ($request->has('price')) {
        $data['price'] = $request->price;
    }

    if ($request->hasFile('image')) {
        $imagePath = $request->file('image')->store('products', 'public');
        $data['image'] = $imagePath;
    }

    $product->update($data);

    return redirect('/product')->with('success', 'Produk berhasil diupdate');
}
public function edit($id)
{
    $product = Product::findOrFail($id);
    return view('edit_product', compact('product'));
}

public function destroy($id)
{
    try {
        $product = Product::findOrFail($id);
        $product->delete();

        // Nama session harus sama dengan yang dicek di script JavaScript Blade kamu
        return redirect()->back()->with('success_delete', true);
    } catch (\Exception $e) {
        return redirect()->back()->with('error', 'Gagal menghapus! Produk ini mungkin sudah memiliki riwayat transaksi.');
    }
}

public function create()
{
    return view('create_product');
}
}