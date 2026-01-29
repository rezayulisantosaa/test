<?php

namespace App\Exports;

use App\Models\MasterItem;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class MasterItemsExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        return MasterItem::with('categories')->get()->map(function ($item) {
            return [
                'Kode' => $item->kode,
                'Nama' => $item->nama,
                'Harga Beli' => $item->harga_beli,
                'Laba' => $item->laba,
                'Supplier' => $item->supplier,
                'Kategori' => $item->categories->pluck('nama')->implode(', ')
            ];
        });
    }

    public function headings(): array
    {
        return [
            'Kode',
            'Nama',
            'Harga Beli',
            'Laba',
            'Supplier',
            'Kategori'
        ];
    }
}
