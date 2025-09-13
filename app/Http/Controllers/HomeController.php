<?php

namespace App\Http\Controllers;

use App\Models\customerModel;
use App\Models\barangkeluarModel;
use App\Models\barangmasukModel;
use App\Models\logModel;
use App\Models\supplierModel;
use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Models\kategoriModel;
use App\Models\stockgudangModel;
use Session;
use Storage;
use Validator;


class HomeController extends Controller
{
    public function index()
    {
        $barangmasuk = barangmasukModel::join('kategori', 'kategori.id_kategori', '=', 'barangmasuk.barangmasuk_nama')->join(
            'supplier',
            'supplier.supplier_id',
            '=',
            'barangmasuk.barangmasuk_supplier'
        )->join('stockgudang', 'stockgudang.id_stock', '=', 'barangmasuk.barangmasuk_nama')->orderBy('barangmasuk_id', 'desc')->limit(10)->get();

        // header("Content-Type: application/json");
        // echo json_encode($barangmasuk);
        // die;
        $barangkeluar = barangkeluarModel::join('kategori', 'kategori.id_kategori', '=', 'barangkeluar.barangkeluar_nama')->join('customer' , 'customer.customer_id', '=', 'barangkeluar.barangkeluar_customer')->join('stockgudang', 'stockgudang.id_stock', '=', 'barangkeluar.barangkeluar_nama')->orderBy('barangkeluar_id', 'desc')->limit(10)->get();

        $jumlahKategori = kategoriModel::all()->count();
        $jumlahProduk = stockgudangModel::all()->count();
        $jumlahBarangKeluar = barangkeluarModel::sum('barangkeluar_jumlah');
        $jumlahBarangMasuk = barangmasukModel::sum('barangmasuk_jumlah');
        $jumlahCustomer = customerModel::all()->count();
        $jumlahSupplier = supplierModel::all()->count();

        // header('Content-Type: application/json');
        // echo json_encode($jumlahKategori);
        // die;

        $data = [
            'jumlahBarangKeluar' => $jumlahBarangKeluar,
            'jumlahKategori' => $jumlahKategori,
            'jumlahProduk' => $jumlahProduk,
            'jumlahBarangMasuk' => $jumlahBarangMasuk,
            'jumlahCustomer' => $jumlahCustomer,
            'jumlahSupplier' => $jumlahSupplier,
            'barangmasuk' => $barangmasuk,
            'barangkeluar' => $barangkeluar,
        ];

        if (session()->has('username')) {
            return view('/index', $data);
        } else {
            return redirect('/login');
        }
    }

    public function login()
    {
        return view('login');
    }


    public function logout()
    {
        session()->flush();
        return redirect('/login');
    }

    public function kategori()
    {
        $daftarKategori = kategoriModel::all();

        $data = [
            'daftarKategori' => $daftarKategori
        ];

        return view('kategori', $data);
    }

    public function addkategori(Request $request)
    {
        // Validate the request

        $validated = $request->validate([
            'nama_kategori' => 'required|string|max:255',
            'gambar_kategori' => 'nullable',
            'deskripsi_kategori' => 'required|string',
        ]);

        // $name = $request->file('gambar_kategori')->getClientOriginalName();
        // $request->file('gambar_kategori')->storeAs('public/images/kategori/', $name);
        // Store new image
        $imagePath = $request->file('gambar_kategori')->store('kategori', 'public');
        $name = $imagePath;

        // Save to the database
        kategoriModel::create([
            'nama_kategori' => $request->nama_kategori,
            'gambar_kategori' => $name,
            'deskripsi_kategori' => $request->deskripsi_kategori,
        ]);

        // Redirect back with a success message
        return redirect()->back()->with('success', 'Data added successfully!');
    }

    public function deletekategori(Request $request)
    {
        $id_kategori = $request->id_kategori;
        $daftarKategori = kategoriModel::where('id_kategori', $id_kategori)->delete();

        if ($daftarKategori) {
            session()->flash('icon', 'success');
            session()->flash('title', 'Berhasil');
            session()->flash('message', 'Kategori berhasil dihapus');

            return response([
                'status' => true,
                "message" => "Kategori Berhasil Dihapus",
            ], 200);
        } else {
            session()->flash('icon', 'error');
            session()->flash('title', 'Gagal');
            session()->flash('message', 'Kategori gagal dihapus');

            return response([
                'status' => false,
                "message" => "Kategori Gagal Dihapus",
            ], 200);
        }
    }

    public function updatekategori(Request $request)
    {
        // Validate the input
        $validator = Validator::make($request->all(), ([
            'nama_kategori' => 'required|string|max:255',
            'gambar_kategori' => 'nullable',
            'deskripsi_kategori' => 'required|string',
        ]));

        // If validation fails, return back with errors
        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        // Find the existing kategori
        $kategori = kategoriModel::findOrFail($request->id_kategori);

        // Update nama kategori
        $kategori->nama_kategori = $request->nama_kategori;

        // Update deskripsi kategori
        $kategori->deskripsi_kategori = $request->deskripsi_kategori;

        // Handle file upload
        if ($request->hasFile('gambar_kategori')) {
            // Delete old image if it exists
            if ($kategori->gambar_kategori && Storage::exists($kategori->gambar_kategori)) {
                Storage::delete($kategori->gambar_kategori);
            }

            // Store new image
            $imagePath = $request->file('gambar_kategori')->store('kategori', 'public');
            $kategori->gambar_kategori = $imagePath;
        }

        // Save the updates
        $kategori->save();

        // Redirect with success message
        return redirect()->back()->with('success', 'Kategori berhasil diupdate');
    }

    public function stock($idkategori)
    {
        $namaKategori = kategoriModel::where('id_kategori', $idkategori)->first()->nama_kategori;
        $daftarStock = stockgudangModel::where('stock_kategori', $idkategori)->get();


        $data = [
            'idkategori' => $idkategori,
            'namaKategori' => $namaKategori,
            'daftarStock' => $daftarStock
        ];

        return view('stockgudang', $data);
    }

    public function addstock(Request $request)
    {
        // Validate the request
        $validated = $request->validate([
            'stock_kategori' => 'required',
            'nama_stock' => 'required|string|max:255',
            'jumlah_stock' => 'required|numeric',
        ]);

        $namaStock = strtolower($request->nama_stock);
        $namaStock = ucwords($namaStock);
        // Save to the database
        stockgudangModel::create([
            'stock_kategori' => $request->stock_kategori,
            'nama_stock' => $namaStock,
            'jumlah_stock' => $request->jumlah_stock,
        ]);

        // Redirect back with a success message
        return redirect()->back()->with('success', 'Data added successfully!');
    }

    public function editstock($id, $idstock)
    {
        $stock = stockgudangModel::where('id_stock', $idstock)->first();

        $data = [
            'stock' => $stock,
            'backUrl' => '/kategori/stock/' . $id,
            'idKategori' => $id 
        ];

        return view('editstockgudang', $data);
    }

    public function saveeditstock(Request $request)
    {
        $id_stock = $request->id_stock;
        $nama_stock = $request->nama_stock;
        $jumlah_stock = $request->jumlah_stock;
        $idKategori = $request->id_kategori;

        $update = stockgudangModel::where('id_stock', $id_stock)->update([
            'nama_stock' => $nama_stock,
            'jumlah_stock' => $jumlah_stock,
        ]);
        return redirect('/kategori/stock/' . $idKategori);
    }

    public function deletestock(Request $request)
    {
        $id_stock = $request->id_stock;
        $stock = stockgudangModel::where('id_stock', $id_stock)->delete();

        if ($stock) {
            session()->flash('icon', 'success');
            session()->flash('title', 'Berhasil');
            session()->flash('message', 'Stock berhasil dihapus');

            return response([
                'status' => true,
                "message" => "Stock Berhasil Dihapus",
            ], 200);
        } else {
            session()->flash('icon', 'error');
            session()->flash('title', 'Gagal');
            session()->flash('message', 'Stock gagal dihapus');

            return response([
                'status' => false,
                "message" => "Stock Gagal Dihapus",
            ], 200);
        }
    }
    
    public function detailstock($idkategori, $idstock)
    {
        $namaStock = stockgudangModel::join('kategori', 'kategori.id_kategori', '=', 'stockgudang.stock_kategori')->where('id_stock', $idstock)->first()->nama_kategori;
        $barangmasuk = barangmasukModel::where('barangmasuk_nama', $idstock)->get();
        $barangkeluar = barangkeluarModel::where('barangkeluar_nama', $idstock)->get();
        $detailStock = stockgudangModel::join('kategori', 'kategori.id_kategori', '=', 'stockgudang.stock_kategori')->where('id_stock', $idstock)->first();
        $logStock = logModel::where('id_stock', $idstock)->get();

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
            'namaStock' => $namaStock,
            'barangmasuk' => $barangMasukArray,
            'barangkeluar' => $barangKeluarArray,
            'detailStock' => $detailStock,
            'logStock' => $logStock
        ];

        return view('detailstockgudang', $data);
    }

}
