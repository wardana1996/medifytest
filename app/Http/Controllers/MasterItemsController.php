<?php

namespace App\Http\Controllers;

use FIle;
use Carbon\Carbon;
use App\Models\MasterItem;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\MasterItemsExport;

class MasterItemsController extends Controller
{
    public function exportExcel(Request $request)
    {
        return Excel::download(
            new MasterItemsExport($request), 
            'master-items.xlsx'
        );
    }
    
    public function index()
    {
        return view('master_items.index.index');
    }

    public function search(Request $request)
    {
        $kode = $request->kode;
        $kategori = $request->kategori;
        $nama = $request->nama;
        $hargamin = $request->hargamin;
        $hargamax = $request->hargamax;

        $data_search = MasterItem::with(['category']);

        if (!empty($kode)) $data_search = $data_search->where('kode', $kode);
        if (!empty($kategori)) {
            $data_search->whereHas('category', function($q) use ($kategori) {
                $q->where('nama', 'LIKE', '%' . $kategori . '%');
            });
        }
        if (!empty($nama)) $data_search = $data_search->where('nama', 'LIKE', '%' . $nama . '%');
        if (!empty($hargamin)) {
            $data_search = $data_search->where('harga_beli', '>=', $hargamin);
        }
        if (!empty($hargamax)) {
            $data_search = $data_search->where('harga_beli', '<=', $hargamax);
        }

        $data_search = $data_search->get()->map(function($item){
            return [
                'kode' => $item->kode,
                'photo' => $item->photo,
                'nama' => $item->nama,
                'jenis' => $item->jenis,
                'harga_beli' => $item->harga_beli,
                'laba' => $item->laba,
                'supplier' => $item->supplier,
                'kategori' => $item->category ? $item->category->nama : '-',
            ];
        });


        return json_encode([
            'status' => 200,
            'data' => $data_search
        ]);
    }

    public function formView($method, $id = 0)
    {
        if ($method == 'new') {
            $item = [];
        } else {
            $item = MasterItem::find($id);
        }

        $categories = \App\Models\CategoryItem::all(); 

        $data['item'] = $item;
        $data['method'] = $method;
        $data['categories'] = $categories; 

        return view('master_items.form.index', $data);
    }

    public function singleView($kode)
    {
        $data['data'] = MasterItem::where('kode', $kode)->first();
        return view('master_items.single.index', $data);
    }

    public function formSubmit(Request $request, $method, $id = 0)
    {
        $path = 'uploads/images/';
        if ($method == 'new') {
            $data_item = new MasterItem;
            $kode = MasterItem::count('id');
            $kode = $kode + 1;
            $kode = str_pad($kode, 5, '0', STR_PAD_LEFT);
            sleep(3);

            $filename = null;

            if ($request->hasFile('photo')) {
                $file = $request->file('photo');
                $filename = $file->getClientOriginalName();
                $file->move(public_path('uploads/images'), $filename);
            }

            $data_item->photo = $filename;
        } else {
            $data_item = MasterItem::find($id);

            $filename = $data_item->photo;
            if ($request->hasFile('photo')) {

                if ($data_item->photo && file_exists(public_path('uploads/images/' . $data_item->photo))) {
                    unlink(public_path('uploads/images/' . $data_item->photo));
                }

                $file = $request->file('photo');
                $filename = $file->getClientOriginalName();
                $file->move(public_path('uploads/images'), $filename);
            }
            $data_item->photo = $filename;
            $kode = $data_item->kode;
        }

        $data_item->nama = $request->nama;
        $data_item->id_category = $request->id_category;
        $data_item->harga_beli = $request->harga_beli;
        $data_item->laba = $request->laba;
        $data_item->kode = $kode;
        $data_item->supplier = $request->supplier;
        $data_item->jenis = $request->jenis;
        $data_item->save();

        return redirect('master-items');
    }

    public function delete($id)
    {
        $item = MasterItem::find($id);

        if ($item && $item->photo) {
            $path = public_path('uploads/images/' . $item->photo);

            if (file_exists($path)) {
                unlink($path);
            }
        }

        $item->delete();

        return redirect('master-items');
    }

    public function updateRandomData()
    {
        $data = MasterItem::get();
        foreach($data as $item)
        {
            $kode = $item->id;
            $kode = str_pad($kode, 5, '0', STR_PAD_LEFT);

            $item->harga_beli = rand(100,1000000);
            $item->laba = rand(10,99);
            $item->kode = $kode;
            $item->supplier = $this->getRandomSupplier();
            $item->jenis = $this->getRandomJenis();
            $item->save();
        }
    }

    private function getRandomSupplier()
    {
        $array = ['Tokopaedi','Bukulapuk','TokoBagas','E Commurz','Blublu'];
        $random = rand(0,4);
        return $array[$random];
    }

    private function getRandomJenis()
    {
        $array = ['Obat','Alkes','Matkes','Umum','ATK'];
        $random = rand(0,4);
        return $array[$random];
    }

    public function print($id)
    {
        $item = MasterItem::with('category')->findOrFail($id);

        $relatedItems = MasterItem::where('id_category', $item->id_category)
                            ->where('id', '!=', $item->id)
                            ->get();

        $data = [
            'item' => $item,
            'relatedItems' => $relatedItems,
            'printed_at' => Carbon::now()->format('d-m-Y H:i:s')
        ];

        $pdf = Pdf::loadView('master_items.print', $data);

        return $pdf->download('item-'.$item->kode.'.pdf');
    }
}
