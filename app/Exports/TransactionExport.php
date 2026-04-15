<?php

namespace App\Exports;

use App\Models\Transaction;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithCustomStartCell;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;

class TransactionExport implements FromCollection, WithHeadings, ShouldAutoSize, WithCustomStartCell, WithEvents
{
    public function collection()
    {
        return Transaction::with('details.product', 'user')->get()->map(function ($trx, $index) {

            $produk = $trx->details->map(function ($d) {
                return $d->product->name;
            })->join(', ');

            return [
                'no' => $index + 1, // Menambahkan No Urut
                'nama_pelanggan' => $trx->customer_name ?? 'Non Member',
                'no_hp' => $trx->telephone ?? '-',
                'poin' => $trx->member->points ?? 0,
                'produk' => $produk,
                'total_harga' => $trx->total,
                'total_kembalian' => $trx->change_amount,
                'tanggal' => $trx->created_at->timezone('Asia/Jakarta')->format('d-m-Y H:i'),
                'petugas' => $trx->user->name ?? '-',
            ];
        });
    }

    public function headings(): array
    {
        return [
            'No',
            'Nama Pelanggan',
            'No HP',
            'Poin Pelanggan',
            'Produk',
            'Total Harga',
            'Total Kembalian',
            'Tanggal',
            'Petugas',
        ];
    }

    // Menentukan agar tabel (headings & collection) dimulai dari baris ke-3
    public function startCell(): string
    {
        return 'A3';
    }

    // Menggunakan Events untuk menulis judul di baris paling atas
    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function(AfterSheet $event) {
                // Menulis judul di cell A1
                $event->sheet->setCellValue('A1', 'LAPORAN TRANSAKSI');
                
                // Menggabungkan (merge) cell dari A1 sampai I1 agar judul di tengah
                $event->sheet->mergeCells('A1:I1');

                // Styling Opsional: Membuat judul tebal (bold) dan di tengah
                $event->sheet->getDelegate()->getStyle('A1')->getFont()->setBold(true)->setSize(14);
                $event->sheet->getDelegate()->getStyle('A1')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
                
                // Styling Header Tabel (Baris ke-3) agar bold
                $event->sheet->getDelegate()->getStyle('A3:I3')->getFont()->setBold(true);
            },
        ];
    }
}