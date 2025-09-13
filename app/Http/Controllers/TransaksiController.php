<?php

namespace App\Http\Controllers;

use App\Models\customerModel;
use App\Models\barangkeluarModel;
use App\Models\barangmasukModel;
use App\Models\kategoriModel;
use App\Models\stockgudangModel;
use App\Models\supplierModel;
use Illuminate\Http\Request;
use Carbon\Carbon;
date_default_timezone_set("Asia/Jakarta");

Carbon::setLocale('id');

class transaksiController extends Controller
{
    public function barangmasuk()
    {
        $barangmasuk = barangmasukModel::all();
        $barang = stockgudangModel::all();
        $supplier = supplierModel::all();
        $kategori = kategoriModel::all();

        $barangMasukArray = array();
        foreach ($barangmasuk as $bm) {
            $tanggal = Carbon::parse($bm->barangmasuk_tanggal);

            $formatedtanggal = $tanggal->translatedFormat('j F Y');

            $barangMasukArray[] = [
                'barangmasuk_id' => $bm->barangmasuk_id,
                'barangmasuk_nama' => stockgudangModel::where('id_stock', $bm->barangmasuk_nama)->first()->nama_stock,
                'barangmasuk_kategori' => kategoriModel::where('id_kategori', stockgudangModel::where('id_stock', $bm->barangmasuk_nama)->first()->stock_kategori)->first()->nama_kategori,
                'barangmasuk_jumlah' => $bm->barangmasuk_jumlah,
                'barangmasuk_tanggal' => $formatedtanggal,
                'barangmasuk_waktu' => date('H:i', strtotime($bm->barangmasuk_tanggal)),
                'barangmasuk_supplier' => supplierModel::where('supplier_id', $bm->barangmasuk_supplier)->first()->supplier_nama,
            ];
        }

        $data = [

            'barangmasuk' => $barangMasukArray,
            'barang' => $barang,
            'supplier' => $supplier,
            'kategori' => $kategori
        ];

        return view('transaksi.barangmasuk', $data);
    }

    public function getbarangbycategory(Request $request)
    {
        $idkategori = $request->id_kategori;
        $barang = stockgudangModel::where('stock_kategori', $idkategori)->get();

        $data = [
            'barang' => $barang
        ];

        return response()->json($data);
    }
    
    public function addbarangmasuk(Request $request)
    {
        // dd($request->all());
        // Validate the request
        $validated = $request->validate([
            'barangmasuk_nama' => 'required|int|max:255',
            'barangmasuk_jumlah' => 'required',
            'barangmasuk_tanggal' => 'required',
            'barangmasuk_supplier' => 'required|int|max:255',
        ]);

        // Save to the database
        barangmasukModel::create([
            'barangmasuk_nama' => $request->barangmasuk_nama,
            'barangmasuk_jumlah' => $request->barangmasuk_jumlah,
            'barangmasuk_tanggal' => $request->barangmasuk_tanggal . " " . date('H:i'),
            'barangmasuk_supplier' => $request->barangmasuk_supplier,
        ]);
        $stockSekarang = stockgudangModel::where('id_stock', $request->barangmasuk_nama)->first()->jumlah_stock;
        stockgudangModel::where('id_stock', $request->barangmasuk_nama)->update([
            'jumlah_stock' => $stockSekarang + $request->barangmasuk_jumlah
        ]);

        // Redirect back with a success message
        session()->flash('icon', 'success');
        session()->flash('title', 'Berhasil');
        session()->flash('message', 'Transaksi barang masuk berhasil dilakukan');
        return redirect('/transaksi/barangmasuk');
    }
    public function cetakbarangmasuk(Request $request)
    {
        $barangmasuk = barangmasukModel::all();

        $barangMasukArray = array();
        foreach ($barangmasuk as $bm) {
            $tanggal = Carbon::parse($bm->barangmasuk_tanggal);

            $formatedtanggal = $tanggal->translatedFormat('j F Y');

            $barangMasukArray[] = [
                'barangmasuk_id' => $bm->barangmasuk_id,
                'barangmasuk_nama' => stockgudangModel::where('id_stock', $bm->barangmasuk_nama)->first()->nama_stock,
                'barangmasuk_kategori' => kategoriModel::where('id_kategori', stockgudangModel::where('id_stock', $bm->barangmasuk_nama)->first()->stock_kategori)->first()->nama_kategori,
                'barangmasuk_jumlah' => $bm->barangmasuk_jumlah,
                'barangmasuk_tanggal' => $formatedtanggal,
                'barangmasuk_waktu' => date('H:i', strtotime($bm->barangmasuk_tanggal)),
                'barangmasuk_supplier' => supplierModel::where('supplier_id', $bm->barangmasuk_supplier)->first()->supplier_nama,
            ];
        }

        $data = [
            'barangmasuk' => $barangMasukArray,
        ];

        return view('transaksi.cetakbarangmasuk', $data);
    }

    public function barangkeluar()
    {
        $barangkeluar = barangkeluarModel::all();
        $barang = stockgudangModel::all();
        $customer = customerModel::all();
        $kategori = kategoriModel::all();

        $barangKeluarArray = array();
        foreach ($barangkeluar as $bk) {
            $tanggal = Carbon::parse($bk->barangkeluar_tanggal);

            $formatedtanggal = $tanggal->translatedFormat('j F Y');

            $barangKeluarArray[] = [
                'barangkeluar_id' => $bk->barangkeluar_id,
                'barangkeluar_nama' => stockgudangModel::where('id_stock', $bk->barangkeluar_nama)->first()->nama_stock,
                'barangkeluar_kategori' => kategoriModel::where('id_kategori', stockgudangModel::where('id_stock', $bk->barangkeluar_nama)->first()->stock_kategori)->first()->nama_kategori,
                'barangkeluar_jumlah' => $bk->barangkeluar_jumlah,
                'barangkeluar_tanggal' => $formatedtanggal,
                'barangkeluar_waktu' => date('H:i', strtotime($bk->barangkeluar_tanggal)),
                'barangkeluar_customer' => customerModel::where('customer_id', $bk->barangkeluar_customer)->first()->customer_nama,
            ];
        }

        $data = [
            'barangkeluar' => $barangKeluarArray,
            'barang' => $barang,
            'customer' => $customer,
            'kategori' => $kategori
        ];

        return view('transaksi.barangkeluar', $data);
    }

    public function addbarangkeluar(Request $request)
    {
        // dd($request->all());
        // Validate the request
        $validated = $request->validate([
            'barangkeluar_nama' => 'required|int|max:255',
            'barangkeluar_jumlah' => 'required',
            'barangkeluar_tanggal' => 'required',
            'barangkeluar_customer' => 'required|int|max:255',
        ]);

        // Save to the database
        barangkeluarModel::create([
            'barangkeluar_nama' => $request->barangkeluar_nama,
            'barangkeluar_jumlah' => $request->barangkeluar_jumlah,
            'barangkeluar_tanggal' => $request->barangkeluar_tanggal . " " . date('H:i'),
            'barangkeluar_customer' => $request->barangkeluar_customer,
        ]);
        $stockSekarang = stockgudangModel::where('id_stock', $request->barangkeluar_nama)->first()->jumlah_stock;
        stockgudangModel::where('id_stock', $request->barangkeluar_nama)->update([
            'jumlah_stock' => $stockSekarang - $request->barangkeluar_jumlah
        ]);

        // Redirect back with a success message
        session()->flash('icon', 'success');
        session()->flash('title', 'Berhasil');
        session()->flash('message', 'Transaksi barang keluar berhasil dilakukan');
        return redirect('/transaksi/barangkeluar');
    }

    public function cetakbarangkeluar(Request $request)
    {
        $barangkeluar = barangkeluarModel::all();

        $barangKeluarArray = array();
        foreach ($barangkeluar as $bk) {
            $tanggal = Carbon::parse($bk->barangkeluar_tanggal);

            $formatedtanggal = $tanggal->translatedFormat('j F Y');

            $barangKeluarArray[] = [
                'barangkeluar_id' => $bk->barangkeluar_id,
                'barangkeluar_nama' => stockgudangModel::where('id_stock', $bk->barangkeluar_nama)->first()->nama_stock,
                'barangkeluar_kategori' => kategoriModel::where('id_kategori', stockgudangModel::where('id_stock', $bk->barangkeluar_nama)->first()->stock_kategori)->first()->nama_kategori,
                'barangkeluar_jumlah' => $bk->barangkeluar_jumlah,
                'barangkeluar_tanggal' => $formatedtanggal,
                'barangkeluar_waktu' => date('H:i', strtotime($bk->barangkeluar_tanggal)),
                'barangkeluar_customer' => customerModel::where('customer_id', $bk->barangkeluar_customer)->first()->customer_nama,
            ];
        }

        $data = [
            'barangkeluar' => $barangKeluarArray,
        ];

        return view('transaksi.cetakbarangkeluar', $data);
    }

}
