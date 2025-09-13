<?php

namespace App\Http\Controllers;

use App\Models\customerModel;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function customer()
    {
        $customer = customerModel::all();

        $data = [
            'customer' => $customer
        ];
        
        return view('customer.customer', $data);
    }   

    public function addcustomer(Request $request)
    {
        // Validate the request
        $validated = $request->validate([
            'customer_nama' => 'required|string|max:255',
            'customer_notelp' => 'required',
            'customer_alamat' => 'required|string',
        ]);

        // Save to the database
        customerModel::create([
            'customer_nama' => $request->customer_nama,
            'customer_notelp' => $request->customer_notelp,
            'customer_alamat' => $request->customer_alamat,
        ]);

        // Redirect back with a success message
        return redirect()->back()->with('success', 'Data added successfully!');
    }

    public function editcustomer($id)
    {
        $customer = customerModel::where('customer_id', $id)->first();

        $data = [
            'customer' => $customer
        ];
        return view('customer.editcustomer', $data);
    }

    public function saveeditcustomer(Request $request)
    {
        $id = $request->customer_id;
        $customer_nama = $request->customer_nama;
        $customer_notelp = $request->customer_notelp;
        $customer_alamat = $request->customer_alamat;

        customerModel::where('customer_id', $id)->update([
            'customer_nama' => $customer_nama,
            'customer_notelp' => $customer_notelp,
            'customer_alamat' => $customer_alamat,
        ]);

        return redirect('/customer');
    }

    public function deletecustomer(Request $request)
    {
        $customer_id = $request->customer_id;
        $customer = customerModel::where('customer_id', $customer_id)->delete();

        if ($customer) {
            session()->flash('icon', 'success');
            session()->flash('title', 'Berhasil');
            session()->flash('message', 'Customer berhasil dihapus');

            return response([
                'status' => true,
                "message" => "Menu Berhasil Dihapus",
            ], 200);
        } else {
            session()->flash('icon', 'error');
            session()->flash('title', 'Gagal');
            session()->flash('message', 'Customer gagal dihapus');

            return response([
                'status' => false,
                "message" => "Customer Gagal Dihapus",
            ], 200);
        }
    }


    public function cetakcustomer(Request $request)
    {
        $customer = customerModel::all();

        $data = [
            'customer' => $customer,
        ];

        return view('customer.cetakcustomer', $data);
    }
}
