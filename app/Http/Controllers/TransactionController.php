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
use Illuminate\Support\Facades\Auth;

class TransactionController extends Controller
{
    /**
     * AJAX Search Member by Phone
     * Digunakan oleh JavaScript di view untuk mencari member terdaftar
     */
    public function getMemberByPhone(Request $request)
    {
        $member = Member::where('telephone', $request->phone)->first();

        if ($member) {
            return response()->json([
                'success' => true,
                'member' => [
                    'id'   => $member->id,
                    'name' => $member->name,
                ]
            ]);
        }

        return response()->json(['success' => false]);
    }

    public function index(Request $request)
    {
        $query = Transaction::with('details.product', 'user');

        // SORT A-Z (invoice)
        if ($request->sort == 'az') { 
            $query->orderBy('invoice', 'asc'); 
        }

        // SORT TOTAL ASC / DESC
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

        // SEARCH (nama + invoice)
        if ($request->search) {
            $query->where(function($q) use ($request) {
                $q->where('customer_name', 'like', '%' . $request->search . '%')
                  ->orWhere('invoice', 'like', '%' . $request->search . '%');
            });
        }

        // DEFAULT SORT
        if (!$request->sort) {
            $query->latest(); 
        }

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
        $payAmount = $request->pay_amount ?? 0;
        $pointToUse = $request->points_used ?? 0;

        $member = null;
        $isFirstTransaction = true;
        $pointEarned = 0; // Default 0 untuk non-member

        // 1. HANDLE MEMBER LOGIC
        if ($request->is_member == "1") {
            // Cari member berdasarkan telepon untuk memastikan tidak duplikat
            $member = Member::where('telephone', $request->telephone)->first();

            if (!$member) {
                // Jika benar-benar tidak ada (member baru), buat baru
                $member = Member::create([
                    'name' => $request->customer_name,
                    'telephone' => $request->telephone,
                    'points' => 0,
                ]);
            } else {
                // Jika member lama ada, cek apakah sudah pernah transaksi sebelumnya
                $isFirstTransaction = !Transaction::where('member_id', $member->id)->exists();
            }
        }

        // 2. HITUNG SUBTOTAL 
        $subtotal = 0;
        foreach ($request->items as $item) {
            if ($item['qty'] <= 0) continue;
            $product = Product::find($item['product_id']);
            if ($product) {
                $subtotal += $product->price * $item['qty'];
            }
        }

        // 3. LOGIKA POIN & TOTAL (Hanya Jika Member)
        if ($member) {
            // Member dapat poin 10% dari subtotal
            $pointEarned = $subtotal * 0.10; 
            
            // Member baru (transaksi pertama) dilarang pakai poin
            if ($isFirstTransaction) { 
                $pointToUse = 0; 
            }
        } else {
            // Jika Non-Member, pastikan semua variabel poin adalah 0
            $pointEarned = 0;
            $pointToUse = 0;
        }

        $total = $subtotal - $pointToUse;
        $kembalian = $payAmount - $total;

        // 4. BUAT DATA TRANSAKSI
        $transaction = Transaction::create([
            'invoice'         => 'INV-' . strtoupper(bin2hex(random_bytes(3))),
            'user_id'         => Auth::id(),
            'is_member'       => $member ? 1 : 0,
            'member_id'       => $member?->id,
            'telephone'       => $member ? $member->telephone : $request->telephone,
            'customer_name'   => $member ? $member->name : ($request->customer_name ?? 'Guest'),
            'payment_amount'  => $payAmount,
            'change_amount'   => $kembalian,
            'subtotal'        => $subtotal,
            'total'           => $total,
            'point'           => $pointEarned,
            'is_point'        => $pointToUse > 0 ? 1 : 0
        ]);

        // 5. DETAIL TRANSAKSI + UPDATE STOK
        foreach ($request->items as $item) {
            if ($item['qty'] <= 0) continue;

            $product = Product::find($item['product_id']);

            if (!$product || $product->stock < $item['qty']) {
                throw new \Exception("Stok produk " . ($product->name ?? 'Unknown') . " tidak cukup");
            }

            $subItem = $product->price * $item['qty'];

            TransactionDetail::create([
                'transaction_id' => $transaction->id,
                'product_id'     => $product->id,
                'price'          => $product->price,
                'quantity'       => $item['qty'],
                'subtotal'       => $subItem
            ]);

            $product->decrement('stock', $item['qty']);
        }

        // 6. UPDATE POIN MEMBER & HITUNG SISA POIN
        $lastPoin = 0; 
        if ($member) {
            // Kurangi jika pakai poin
            if ($pointToUse > 0) { 
                $member->decrement('points', $pointToUse); 
            }
            // Tambah poin baru hasil belanja
            $member->increment('points', $pointEarned);
            
            // Refresh data member untuk mendapatkan saldo poin terbaru setelah kalkulasi
            $member->refresh();
            $lastPoin = $member->points;
        }

        DB::commit();

        // 7. PREPARE DATA UNTUK STRUK (VIEW)
        $products = TransactionDetail::with('product')
                    ->where('transaction_id', $transaction->id)->get();
        $pointsUsed = $pointToUse;

        return view('struck', compact(
            'transaction', 
            'products', 
            'member', 
            'kembalian', 
            'pointsUsed', 
            'lastPoin', 
            'pointEarned'
        ));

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
        $payAmount = $request->pay_amount ?? $total;
        $simulasiPoin = $total * 0.10;

        $member = null;
        $isFirst = true;
        $currentPoints = 0;

        if ($request->telephone) {
            $member = Member::where('telephone', $request->telephone)->first();
            
            if ($member) {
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

        if ($request->is_member == "1") {
            return view('member', compact('products', 'total', 'simulasiPoin', 'member', 'isFirst', 'currentPoints', 'payAmount'));
        }

        return view('transaction_data', compact('products', 'total', 'simulasiPoin', 'member', 'isFirst', 'payAmount'));
    }

    public function export()
    {
        return Excel::download(new TransactionExport, 'laporan-pembelian.xlsx');
    }

   public function downloadPdf($id)
{
    // 1. Tambahkan 'member' di dalam with() agar data poin bisa diambil
    $transaction = Transaction::with(['details.product', 'member'])->findOrFail($id);
    $products = $transaction->details;

    // 2. Definisi variabel $lastPoin agar tidak "Undefined"
    // Jika member ada, ambil poinnya. Jika tidak (Guest), set jadi 0.
    $lastPoin = ($transaction->member) ? $transaction->member->points : 0;

    // 3. Masukkan 'lastPoin' ke dalam compact()
    $pdf = Pdf::loadView('transaction_pdf', compact('transaction', 'products', 'lastPoin'));

    return $pdf->download('struk-' . $transaction->invoice . '.pdf');
}
}