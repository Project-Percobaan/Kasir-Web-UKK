<?php
namespace App\Exports;

use App\Models\Transaction;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;


class TransactionExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        return Transaction::with('details.product', 'user')->get()->map(function ($trx) {

            $produk = $trx->details->map(function ($d) {
                return $d->product->name;
            })->join(', ');

            return [
                'nama_pelanggan' => $trx->customer_name ?? 'Non Member',
                'no_hp' => $trx->telephone ?? '-',
                'poin' => $trx->member->points ?? 0,
                'produk' => $produk,
                'total_harga' => $trx->total,
                'total_bayar' => $trx->pay_amount,
                'total_diskon_poin' => $trx->point_discount,
                'total_kembalian' => $trx->change_amount,
                'tanggal' => $trx->created_at->format('d-m-Y'),
                'petugas' => $trx->user->name ?? '-',
            ];
        });
    }

    public function headings(): array
    {
        return [
            'Nama Pelanggan',
            'No HP',
            'Poin Pelanggan',
            'Produk',
            'Total Harga',
            'Total Bayar',
            'Total Diskon Poin',
            'Total Kembalian',
            'Tanggal',
            'Petugas',
        ];
    }
}