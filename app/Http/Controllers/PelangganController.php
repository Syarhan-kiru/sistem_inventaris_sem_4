<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use Illuminate\Http\Request;

class PelangganController extends Controller
{
    public function index()
    {
        $pelanggan = Pelanggan::all();
        return view('pelanggan.view', compact('pelanggan'));

    }
    public function tambah()
    {
        $html = view('pelanggan.tambah')->render();
        return response()->json([
            'data' => $html
        ]);
    }
    public function simpan(Request $request)
    {
        $validated = $request->validate([
            'kode' => 'required',
            'nama' => 'required',
            'email' => 'required',
            'nohp' => 'required',
            'alamat' => 'required',
        ]);
        Pelanggan::create([
            'kode_pelanggan' => $request->kode,
            'nama_pelanggan' => $request->nama,
            'email_pelanggan' => $request->email,
            'nohp_pelanggan' => $request->nohp,
            'alamat_pelanggan' => $request->alamat,
        ]);
        return redirect()->back()->with('success', 'data berhasil dikembalikan');
    }
    public function hapus($id){
        $pelanggan = Pelanggan::findOrFail($id);
        $pelanggan->delete();
        return redirect()->back()->with('success','data berhasil dihapus');
    }
    /**
     * Show the form for creating a new resource.
     */
    public function edit($id)
{
    $pelanggan = Pelanggan::where('kode_pelanggan', $id)->first();
    $html = view('pelanggan.edit', compact('pelanggan'))->render();

    return response()->json([
        'data' => $html
    ]);
}

public function update(Request $request)
{
    $request->validate([
        'kode'   => 'required',
        'nama'   => 'required',
        'email' => 'required',
        'nohp'  => 'required',
        'alamat'  => 'required',
    ]);

    $pelanggan = Pelanggan::where('kode_pelanggan', $request->kode)->first();
    
    if ($pelanggan) {
        $pelanggan->update([
            'nama_pelanggan'   => $request->nama,
            'email_pelanggan' => $request->email,
            'nohp_pelanggan'         => $request->nohp,
            'alamat_pelanggan'         => $request->alamat,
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
    public function show(Pelanggan $pelanggan)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Pelanggan $pelanggan)
    {
        //
    }
}
