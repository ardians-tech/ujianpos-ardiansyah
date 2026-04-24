<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class salesController extends Controller
{
    public function index() {
        // Kita gunakan Join agar bisa menampilkan Nama Supplier, bukan cuma ID-nya
        $sales = DB::table('sales')
            ->join('suppliers', 'sales.supplier_id', '=', 'suppliers.id')
            ->select('sales.*', 'suppliers.name as supplier_name')
            ->get();
        return view('sales.index', compact('sales'));
    }

    public function create() {
        $suppliers = DB::table('suppliers')->get(); // Ambil daftar supplier
        return view('sales.add', compact('suppliers'));
    }

    public function store(Request $request) {
        DB::table('sales')->insert([
            'id'          => $request->product_id, // PK (ID Produk)
            'supplier_id' => $request->supplier_id, // FK
            'total'       => $request->total,
        ]);
        return redirect()->route('sales.index')->with('success', 'Data transaksi berhasil ditambahkan!');
    }

    public function edit($id) {
        $sale = DB::table('sales')->where('id', $id)->first();
        $suppliers = DB::table('suppliers')->get();
        return view('sales.edit', compact('sale', 'suppliers'));
    }

    public function update(Request $request, $id) {
        DB::table('sales')->where('id', $id)->update([
            'supplier_id' => $request->supplier_id,
            'total'       => $request->total,
        ]);
        return redirect()->route('sales.index')->with('success', 'Data transaksi berhasil diperbarui!');
    }

    public function destroy($id) {
        DB::table('sales')->where('id', $id)->delete();
        return redirect()->route('sales.index')->with('success', 'Data transaksi berhasil dihapus!');
    }


}
