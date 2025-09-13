<?php

namespace App\Http\Controllers;

use App\Models\supplierModel;
use Carbon\Carbon;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
    public function supplier()
    {
        $supplier = supplierModel::all();

        $data = [
            'supplier' => $supplier
        ];
        
        return view('supplier.supplier', $data);
    }

    public function addsupplier(Request $request)
    {
        // Validate the request
        $validated = $request->validate([
            'supplier_nama' => 'required|string|max:255',
            'supplier_notelp' => 'required',
            'supplier_alamat' => 'required|string',
        ]);

        // Save to the database
        supplierModel::create([
            'supplier_nama' => $request->supplier_nama,
            'supplier_notelp' => $request->supplier_notelp,
            'supplier_alamat' => $request->supplier_alamat,
        ]);

        // Redirect back with a success message
        return redirect()->back()->with('success', 'Data added successfully!');
    }

    public function editsupplier($id)
    {
        $supplier = supplierModel::where('supplier_id', $id)->first();

        $data = [
            'supplier' => $supplier
        ];
        return view('supplier.editsupplier', $data);
    }

    public function saveeditsupplier(Request $request)
    {
        $id = $request->supplier_id;
        $supplier_nama = $request->supplier_nama;
        $supplier_notelp = $request->supplier_notelp;
        $supplier_alamat = $request->supplier_alamat;

        supplierModel::where('supplier_id', $id)->update([
            'supplier_nama' => $supplier_nama,
            'supplier_notelp' => $supplier_notelp,
            'supplier_alamat' => $supplier_alamat,
        ]);

        return redirect('/supplier');
    }

    public function deletesupplier(Request $request)
    {
        $supplier_id = $_POST['supplier_id'];

        $supplier = supplierModel::where('supplier_id', $supplier_id)->delete();

        if ($supplier) {
            session()->flash('icon', 'success');
            session()->flash('title', 'Berhasil');
            session()->flash('message', 'supplier berhasil dihapus');

            return response([
                'status' => true,
                "message" => "Menu Berhasil Dihapus",
            ], 200);
        } else {
            session()->flash('icon', 'error');
            session()->flash('title', 'Gagal');
            session()->flash('message', 'supplier gagal dihapus');

            return response([
                'status' => false,
                "message" => "supplier Gagal Dihapus",
            ], 200);
        }
    }

    public function cetaksupplier(Request $request)
    {
        $supplier = supplierModel::all();

        $data = [
            'supplier' => $supplier,
        ];

        return view('supplier.cetaksupplier', $data);
    }
}
