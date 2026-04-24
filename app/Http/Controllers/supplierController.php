<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class supplierController extends Controller
{
    //Read
    public function index()
    {
        $suppliers = DB::table('suppliers')->get();
        return view('suppliers.index', compact('suppliers'));
    }

    //Create
    public function create()
    {
        return view('suppliers.add');
    }

    // Save
    public function store(Request $request) {
        DB::table('suppliers')->insert([
            'name'    => $request->name,
            'address' => $request->address,
            'phone'   => $request->phone,
            'email'   => $request->email,
        ]);
        return redirect()->route('suppliers.index') ->with('success', 'Data supplier berhasil ditambahkan!');
    }

    //Edit
    public function edit($id)
    {
        $supplier = DB::table('suppliers')->where('id', $id)->first();
        return view('suppliers.edit', compact('supplier'));
    }

    // Update
    public function update(Request $request, $id) {
        DB::table('suppliers')->where('id', $id)->update([
            'name'    => $request->name,
            'address' => $request->address,
            'phone'   => $request->phone,
            'email'   => $request->email,
        ]);
        return redirect()->route('suppliers.index')->with('success', 'Data supplier berhasil diperbarui!');
    }

    //Delete
    public function destroy($id)
    {
        DB::table('suppliers')->where('id', $id)->delete();
        return redirect()->route('suppliers.index')->with('success', 'Data supplier berhasil dihapus!');
    }
}
