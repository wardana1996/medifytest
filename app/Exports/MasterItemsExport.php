<?php

namespace App\Exports;

use App\Models\MasterItem;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Illuminate\Http\Request;

class MasterItemsExport implements FromCollection, WithHeadings
{
    protected $request;

    public function __construct($request)
    {
        $this->request = $request;
    }

    public function collection()
    {
        $kode = $this->request->kode;
        $kategori = $this->request->kategori;
        $nama = $this->request->nama;
        $hargamin = $this->request->hargamin;
        $hargamax = $this->request->hargamax;

        $query = MasterItem::with('category');

        if (!empty($kode)) {
            $query->where('kode', $kode);
        }

        if (!empty($kategori)) {
            $query->whereHas('category', function($q) use ($kategori) {
                $q->where('nama', 'LIKE', '%' . $kategori . '%');
            });
        }

        if (!empty($nama)) {
            $query->where('nama', 'LIKE', '%' . $nama . '%');
        }

        if (!empty($hargamin)) {
            $query->where('harga_beli', '>=', $hargamin);
        }

        if (!empty($hargamax)) {
            $query->where('harga_beli', '<=', $hargamax);
        }

        return $query->get()->map(function($item, $index){

            $harga_jual = $item->harga_beli + ($item->harga_beli * $item->laba / 100);

            return [
                $index + 1,
                $item->category ? $item->category->nama : '-',
                $item->nama,
                $item->supplier,
                $item->harga_beli,
                $item->laba,
                round($harga_jual),
            ];
        });
    }

    public function headings(): array
    {
        return [
            'No',
            'Nama Kategori',
            'Nama Item',
            'Supplier',
            'Harga',
            'Laba (%)',
            'Harga Jual',
        ];
    }
}