<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Member;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Exports\TransactionExport;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;

class TransactionController extends Controller
{
   public function index(Request $request)
{
    $query = Transaction::with('details.product', 'user');

    // SORT A-Z (invoice)
    if ($request->sort == 'az') { 
        $query->orderBy('invoice', 'asc'); 
    }

    // 🔥 SORT TOTAL ASC / DESC
    if ($request->sort == 'asc') {
        $query->orderBy('total', 'asc');
    } elseif ($request->sort == 'desc') {
        $query->orderBy('total', 'desc');
    }

    // FILTER HARGA
    if ($request->min_price) { 
        $query->where('total', '>=', $request->min_price); 
    }

    if ($request->max_price) { 
        $query->where('total', '<=', $request->max_price); 
    }

    // FILTER TANGGAL
    if ($request->date) { 
        $query->whereDate('created_at', $request->date); 
    }

    // 🔥 SEARCH (nama + invoice)
    if ($request->search) {
        $query->where(function($q) use ($request) {
            $q->where('customer_name', 'like', '%' . $request->search . '%')
              ->orWhere('invoice', 'like', '%' . $request->search . '%');
        });
    }

    // 🔥 DEFAULT SORT (biar rapi kalau ga pilih apa-apa)
    if (!$request->sort) {
        $query->latest(); // berdasarkan created_at desc
    }

    // 🔥 PAGINATION + BAWA QUERY
    $transactions = $query->paginate(5)->withQueryString();

    return view('transaction', compact('transactions'));
}

    public function show($id)
{
    $transaction = Transaction::with('details.product', 'user', 'member')->findOrFail($id);

    return response()->json($transaction);
}
   public function store(Request $request)
{
    DB::beginTransaction();

    try {
        // 0. DEFINISIKAN VARIABEL DARI REQUEST (PENTING!)
        $payAmount = $request->pay_amount ?? 0; // Ambil dari input hidden di member.blade.php
        $pointToUse = $request->points_used ?? 0; // Sesuaikan dengan name="points_used" di view

        $member = null;
        $isFirstTransaction = true;

        // 1. HANDLE MEMBER
        if ($request->is_member) {
            if ($request->member_id) {
                $member = Member::find($request->member_id);
                $transactionExists = Transaction::where('member_id', $member->id)->exists();
                if ($transactionExists) {
                    $isFirstTransaction = false;
                }
            } else {
                $member = Member::create([
                    'name' => $request->customer_name,
                    'telephone' => $request->telephone,
                    'points' => 0,
                ]);
            }
        }

        // 2. HITUNG SUBTOTAL 
        $subtotal = 0;
        foreach ($request->items as $item) {
            $product = Product::find($item['product_id']);
            $subtotal += $product->price * $item['qty'];
        }

        // 3. LOGIKA POIN & TOTAL
        $pointEarned = $subtotal * 0.10; 
        
        // Proteksi jika user nakal bypass poin di transaksi pertama
        if ($isFirstTransaction) { $pointToUse = 0; }

        $total = $subtotal - $pointToUse;
        $kembalian = $payAmount - $total; // Sekarang variabel ini sudah aman

        // 4. BUAT TRANSAKSI (SESUAI KOLOM DB KAMU)
        $transaction = Transaction::create([
            'invoice'         => 'INV-' . strtoupper(bin2hex(random_bytes(3))),
            'user_id'         => auth()->id(),
            'is_member'       => $member ? 1 : 0,
            'member_id'       => $member?->id,
            'telephone'       => $member ? $member->telephone : $request->telephone,
            'customer_name'   => $member ? $member->name : ($request->customer_name ?? 'Guest'),
            'payment_amount'  => $payAmount,   // Nama kolom sesuai gambar DB
            'change_amount'   => $kembalian,   // Nama kolom sesuai gambar DB
            'subtotal'        => $subtotal,
            'total'           => $total,
            'point'           => $pointEarned,
            'is_point'        => $pointToUse > 0 ? 1 : 0
        ]);

       // 5. DETAIL + KURANGI STOK
foreach ($request->items as $item) {

    if ($item['qty'] == 0) continue;

    $product = Product::find($item['product_id']);

    // 🔥 VALIDASI STOK (INI YANG PENTING)
    if ($product->stock < $item['qty']) {
        throw new \Exception("Stok produk {$product->name} tidak cukup");
    }

    $subItem = $product->price * $item['qty'];

    TransactionDetail::create([
        'transaction_id' => $transaction->id,
        'product_id'     => $product->id,
        'price'          => $product->price,
        'quantity'       => $item['qty'],
        'subtotal'       => $subItem
    ]);

    // 🔥 BARU DIKURANGI
    $product->decrement('stock', $item['qty']);
}
        

        // 6. UPDATE POIN MEMBER
        if ($member) {
            if ($pointToUse > 0) { $member->decrement('points', $pointToUse); }
            $member->increment('points', $pointEarned);
        }

        DB::commit();

        // 7. RETURN KE VIEW STRUK (Bukan JSON!)
        $products = TransactionDetail::with('product')
                    ->where('transaction_id', $transaction->id)->get();

        $pointsUsed = $pointToUse; // Pastikan variabel ini sudah didefinisikan di awal

        return view('struck', compact('transaction', 'products', 'member', 'kembalian', 'pointsUsed'));

    } catch (\Exception $e) {
        DB::rollBack();
        return redirect()->back()->with('error', 'Gagal: ' . $e->getMessage());
    }
}

    public function create(Request $request)
    {
        $query = Product::query();
        if ($request->search) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }
        $products = $query->get();

        return view('create_transaction', compact('products'));
    }

  public function transactionData(Request $request)
{
    // 1. Pastikan items ada
// Ganti baris 143 yang tadi:
if (!$request->items) {
    return redirect()->route('transactions.create')->with('error', 'Keranjang kosong');
}
    $items = collect($request->items)->filter(fn($item) => $item['qty'] > 0);
    $products = Product::whereIn('id', $items->pluck('product_id'))->get();

    foreach ($products as $product) {
        $itemDetail = $items->firstWhere('product_id', $product->id);
        $product->qty = $itemDetail['qty'];
        $product->subtotal = $product->price * $product->qty;
    }

    $total = $products->sum('subtotal');
    
    // --- TAMBAHKAN BARIS INI ---
    // Ambil input pay_amount dari form sebelumnya, jika kosong isi dengan $total
    $payAmount = $request->pay_amount ?? $total;
    // ---------------------------

    $simulasiPoin = $total * 0.10;

    // 2. Logika Cek Member & Poin
    $member = null;
    $isFirst = true;
    $currentPoints = 0;

    if($request->telephone) {
        $member = Member::where('telephone', $request->telephone)->first();
        
        if($member) {
            $currentPoints = $member->points; 
            $isFirst = !Transaction::where('member_id', $member->id)->exists();
        } else {
            $member = (object) [
                'id' => null,
                'name' => $request->customer_name,
                'telephone' => $request->telephone
            ];
            $isFirst = true;
            $currentPoints = 0;
        }
    }

    // 3. PENENTU HALAMAN
    if ($request->is_member == "1") {
        // PASTIKAN 'payAmount' dimasukkan ke dalam compact() agar bisa dibaca di member.blade.php
        return view('member', compact('products', 'total', 'simulasiPoin', 'member', 'isFirst', 'currentPoints', 'payAmount'));
    }

    // Tambahkan juga di sini untuk keamanan jika di halaman transaction_data membutuhkannya
    return view('transaction_data', compact('products', 'total', 'simulasiPoin', 'member', 'isFirst', 'payAmount'));
}

public function export()
{
    return Excel::download(new TransactionExport, 'laporan-pembelian.xlsx');
}

public function downloadPdf($id)
{
    $transaction = Transaction::with('details.product')->findOrFail($id);
    $products = $transaction->details;

    $pdf = Pdf::loadView('transaction_pdf', compact('transaction', 'products'));

    return $pdf->download('struk-pembayaran.pdf');
}
}