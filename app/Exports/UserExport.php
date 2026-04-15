<?php

namespace App\Exports;

use App\Models\User;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithCustomStartCell;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;

class UserExport implements FromCollection, WithHeadings, WithMapping, WithCustomStartCell, WithEvents
{
    private $rowNumber = 0;

    public function collection()
    {
        return User::all();
    }

    // Tentukan sel mulai (Baris ke-3 sesuai permintaan)
    public function startCell(): string
    {
        return 'A3';
    }

    // Header untuk baris ke-3
    public function headings(): array
    {
        return [
            'No',
            'Nama',
            'Email',
            'Password', // Ini akan berisi string terenkripsi
            'Tanggal & Jam Terdaftar'
        ];
    }

    // Mapping data per kolom
    public function map($user): array
    {
        return [
            ++$this->rowNumber,
            $user->name,
            $user->email,
            $user->password, 
            $user->created_at->timezone('Asia/Jakarta')->format('d-m-Y H:i')
        ];
    }

    // Event untuk Judul di Baris pertama
    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function(AfterSheet $event) {
                // Judul di Baris 1
                $event->sheet->mergeCells('A1:E1');
                $event->sheet->setCellValue('A1', 'DATA USER');
                
                // Styling opsional (membuat judul tebal dan tengah)
                $event->sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14);
                $event->sheet->getStyle('A3:E3')->getFont()->setBold(true);
            },
        ];
    }
}