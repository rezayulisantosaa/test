<?php

namespace App\Http\Controllers;

use App\Models\MasterItem;
use Illuminate\Http\Request;

class MasterItemsController extends Controller
{
    public function index()
    {
        return view('master_items.index.index');
    }

    public function search(Request $request)
    {
        $data_search = MasterItem::query();

        if ($request->kode) {
            $data_search->where('kode', $request->kode);
        }

        if ($request->nama) {
            $data_search->where('nama', 'LIKE', '%'.$request->nama.'%');
        }

        if ($request->hargamin) {
            $data_search->where('harga_beli', '>=', $request->hargamin);
        }

        if ($request->hargamax) {
            $data_search->where('harga_beli', '<=', $request->hargamax);
        }

        $data_search = $data_search
            ->select('kode','nama','jenis','harga_beli','laba','supplier')
            ->orderBy('id')
            ->get();

        return response()->json([
            'status' => 200,
            'data' => $data_search
        ]);
    }

    public function formView($method, $id = 0)
    {
        if ($method === 'new') {
            $item = new MasterItem();
        } else {
            $item = MasterItem::with('categories')->findOrFail($id);
        }

        return view('master_items.form.index', [
            'item' => $item,
            'method' => $method
        ]);
    }

    public function singleView($kode)
    {
        $data = MasterItem::with('categories')
            ->where('kode', $kode)
            ->first();

        return view('master_items.single.index', compact('data'));
    }

    public function formSubmit(Request $request, $method, $id = 0)
    {
        if ($method === 'new') {
            $data_item = new MasterItem();
            $kode = str_pad(MasterItem::count() + 1, 5, '0', STR_PAD_LEFT);
        } else {
            $data_item = MasterItem::findOrFail($id);
            $kode = $data_item->kode;
        }

        $data_item->nama = $request->nama;
        $data_item->harga_beli = $request->harga_beli;
        $data_item->laba = $request->laba;
        $data_item->kode = $kode;
        $data_item->supplier = $request->supplier;
        $data_item->jenis = $request->jenis;
        $data_item->save();


        if ($request->has('categories')) {
            $data_item->categories()->sync($request->categories);
        }

        return redirect('master-items');
    }

    public function delete($id)
    {
        MasterItem::findOrFail($id)->delete();
        return redirect('master-items');
    }
}
