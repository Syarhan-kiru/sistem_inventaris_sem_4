<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use Illuminate\Http\Request;

class BarangController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $barang = Barang::all();
        return view('barang.view',compact('barang'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function tambah(){
        $html = view('barang.tambah')->render();
        return response()->json([
            'data'=>$html
        ]);
    }
    public function simpan(Request $request){
        $validated = $request->validate([
            'kode' =>'required',
            'nama'=>'required',
             'satuan'=>'required',
              'harga'=>'required','numeric',
              'stock'=>'required','integer'
        ]);
        Barang::create([
            'kode_barang'=>$request->kode,
            'nama_barang'=>$request-> nama,
            'satuan_barang'=>$request->satuan,
            'harga_barang'=>$request->harga,
            'stock_barang'=>$request-> stock,
        ]);
        return redirect()->back()->with('succes','data berhasil dikembalikan');
    }
    public function hapus($id){
        $barang = Barang::findOrFail($id);
        $barang->delete();
        return redirect()->back()->with('succes','data berhasil dihapus');
    }
    
        public function edit($id)
{
    $barang = Barang::where('kode_barang', $id)->first();
    $html = view('barang.edit', compact('barang'))->render();

    return response()->json([
        'data' => $html
    ]);
}

public function update(Request $request)
{
    $request->validate([
        'kode'   => 'required',
        'nama'   => 'required',
        'satuan' => 'required',
        'harga'  => 'required|numeric',
        'stock'  => 'required|integer',
    ]);

    $barang = Barang::where('kode_barang', $request->kode)->first();
    
    if ($barang) {
        $barang->update([
            'nama_barang'   => $request->nama,
            'satuan_barang' => $request->satuan,
            'harga'         => $request->harga,
            'stock'         => $request->stock,
        ]);
        
        return redirect()->back()->with('success', 'Data barang berhasil diperbarui!');
    }
    
    return redirect()->back()->with('error', 'Data tidak ditemukan.');
}
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Barang $barang)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
   

    /**
     * Update the specified resource in storage.
     */
   

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Barang $barang)
    {
        //
    }
}
