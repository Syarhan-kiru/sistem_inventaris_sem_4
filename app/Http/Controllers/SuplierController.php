<?php

namespace App\Http\Controllers;

use App\Models\Suplier;
use Illuminate\Http\Request;


class SuplierController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $suplier = Suplier::all();
        return view('suplier.view', compact('suplier'));
    }
    public function tambah()
    {
        $html = view('suplier.tambah')->render();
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
        Suplier::create([
            'kode_suplier' => $request->kode,
            'nama_suplier' => $request->nama,
            'email_suplier' => $request->email,
            'nohp_suplier' => $request->nohp,
            'alamat_suplier' => $request->alamat,
        ]);
        return redirect()->back()->with('succes', 'data berhasil dikembalikan');
    }
    public function hapus($id)
    {
        $suplier = Suplier::findOrFail($id);
        $suplier->delete();
        return redirect()->back()->with('succes', 'data berhasil dihapus');
    }
    public function edit($id)
    {
        $suplier = Suplier::where('kode_suplier', $id)->first();
        $html = view('suplier.edit', compact('suplier'))->render();

        return response()->json([
            'data' => $html
        ]);
    }

    public function update(Request $request)
    {
        $request->validate([
            'kode' => 'required',
            'nama' => 'required',
            'email' => 'required',
            'nohp' => 'required',
            'alamat' => 'required',
        ]);

        $suplier = Suplier::where('kode_suplier', $request->kode)->first();

        if ($suplier) {
            $suplier->update([
                'nama_suplier' => $request->nama,
                'email_suplier' => $request->email,
                'nohp_suplier' => $request->nohp,
                'alamat_suplier' => $request->alamat,
            ]);

            return redirect()->back()->with('success', 'Data barang berhasil diperbarui!');
        }

        return redirect()->back()->with('error', 'Data tidak ditemukan.');
    }

    /**
     * Show the form for creating a new resource.
     */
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
    public function show(Suplier $suplier)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Suplier $suplier)
    {
        //
    }
}
