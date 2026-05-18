<?php

namespace App\Http\Controllers;

use App\Models\User;
use Hash;
use Illuminate\Http\Request;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
         $user = User::all();
        return view('user.view', compact('user'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function tambah()
    {
        $html = view('user.tambah')->render();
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
            'pass' => 'required',
            'level' => 'required',
        ]);
        User::create([
            'kode_user' => $request->kode,
            'nama_user' => $request->nama,
            'email_user' => $request->email,
            'pass_user' => hash:: make ($request->pass),
            'level_user' => $request->level,
        ]);
        return redirect()->back()->with('succes', 'data berhasil dikembalikan');
    }
    public function hapus($id)
    {
        $user = User::findOrFail($id);
        $user->delete();
        return redirect()->back()->with('succes', 'data berhasil dihapus');
    }
    public function edit($id)
{
    $user = User::where('kode_user', $id)->first();
    $html = view('user.edit', compact('user'))->render();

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
        'level'  => 'required',
    ]);

    $user = User::where('kode_user', $request->kode)->first();
    
    if ($user) {
        $data = [
            'nama_user'   => $request->nama,
            'email_user' => $request->email,
            'level_user'    => $request->level,
        ];

        if ($request->filled('pass')) {
            $data['pass_user'] = Hash::make($request->pass);
        }

        $user->update($data);
        
        return redirect()->back()->with('success', 'Data user berhasil diperbarui!');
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
    public function show(User $user)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
  
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user)
    {
        //
    }
}
