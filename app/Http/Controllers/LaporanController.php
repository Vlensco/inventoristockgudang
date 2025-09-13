<?php

namespace App\Http\Controllers;

use App\Models\customerModel;
use App\Models\barangkeluarModel;
use App\Models\barangmasukModel;
use App\Models\kategoriModel;
use App\Models\stockgudangModel;
use App\Models\supplierModel;
use Carbon\Carbon;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function laporanbarangmasuk()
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

        return view('laporan.barangmasuk', $data);
    }

    public function laporanbarangkeluar()
    {
        $barangkeluar = barangkeluarModel::all();
        $barang = stockgudangModel::all();
        $customer = customerModel::all();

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
            'customer' => $customer
        ];

        return view('laporan.barangkeluar', $data);
    }

    public function laporansupplier()
    {
        $supplier = supplierModel::all();

        $data = [
            'supplier' => $supplier
        ];
        
        return view('laporan.supplier', $data);
    }

    public function laporancustomer()
    {
        $customer = customerModel::all();

        $data = [
            'customer' => $customer
        ];
        
        return view('laporan.customer', $data);
    }

    //Cetak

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

        return view('laporan.cetakbarangmasuk', $data);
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

        return view('laporan.cetakbarangkeluar', $data);
    }

    public function cetakcustomer(Request $request)
    {
        $customer = customerModel::all();

        $data = [
            'customer' => $customer,
        ];

        return view('laporan.cetakcustomer', $data);
    }

    public function cetaksupplier(Request $request)
    {
        $supplier = supplierModel::all();

        $data = [
            'supplier' => $supplier,
        ];

        return view('laporan.cetaksupplier', $data);
    }
}
