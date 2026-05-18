<?php

namespace App\Http\Controllers;
use App\Models\Barang;
use App\Models\BarangMasuk;
use Illuminate\Http\Request;
use function Termwind\render;
use Illuminate\Support\Facades\DB;
use App\Models\Suplier;

class BarangMasukController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $barang = BarangMasuk::with('suplier')->get();
        return view('barangmasuk.view', compact('barang'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function tambah()
    {
        return view("barangmasuk.tambah");
    }
    public function datatemp()
    {
        $temp = \DB::table('temp_barang_masuk')->get();
        return view('barangmasuk.datatemp', compact('temp'))->render();
    }

    /**
     * Store a newly created resource in storage.
     */
    public function carisuplier()
    {
        $suplier = Suplier::all();
        $html = view('barangmasuk.carisuplier', compact('suplier'))->render();
        return response()->json([
            'data' => $html
        ]);
    }
    public function caribarang()
    {
        $barang = Barang::all();
        $html = view('barangmasuk.caribarang', compact('barang'))->render();
        return response()->json([
            'data' => $html
        ]);
    }

    public function simpanTemp(Request $request)
    {
        $request->validate([
            'kodebrg' => 'required',
            'namabrg' => 'required',
            'jumlahbrg' => 'required|numeric|min:1'
        ]);

        DB::table('temp_barang_masuk')->insert([
            'tmp_kode_user' => '-',
            'kode_barang' => $request->kodebrg,
            'nama_barang' => $request->namabrg,
            'quantity' => $request->jumlahbrg,
        ]);
        return response()->json([
            'status' => true,
            'message' => 'Barang berhasil ditambahkan'
        ]);
    }
    public function hapustemp(Request $request)
    {
        DB::table('temp_barang_masuk')
            ->where('kode_barang', $request->kode)
            ->delete();
        return response()->json([
            'status' => true
        ]);

    }

    public function batal()
    {
        DB::table('temp_barang_masuk')
            ->delete();
        return response()->json([
            'status' => true
        ]);
    }
    /**
     * Display the specified resource.
     */
    public function simpan(Request $request)
    {
        $request->validate([
            'kode' => 'required',
            'tgl' => 'required',
            'kodesup' => 'required'
        ]);

        DB::beginTransaction();
        try {
            $bm = BarangMasuk::create([
                'kode_bm' => $request->kode,
                'tgl_bm' => $request->tgl,
                'bm_kode_suplier' => $request->kodesup
            ]);

            $temp = DB::table('temp_barang_masuk')->get();

            if ($temp->isEmpty()) {
                return response()->json([
                    'status' => false,
                    'message' => 'Data barang masih kosong'
                ]);
            }

            foreach ($temp as $t) {
                DB::table('dt_barang_masuk')->insert([
                    'dt_kode_bm' => $request->kode,
                    'dt_kode_barang' => $t->kode_barang,
                    'nama_barang' => $t->nama_barang,
                    'quantity' => $t->quantity,
                ]);
            }

            DB::table('temp_barang_masuk')->delete();

            DB::commit();

            return response()->json([
                'status' => true,
                'message' => 'Transaksi berhasil disimpan'
            ]);

        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'status' => false,
                'message' => 'Gagal menyimpan transaksi',
                'error' => $e->getMessage()
            ]);
        }
    }
        public function hapus($id)
        {
            $barangmasuk = BarangMasuk::findOrFail($id);
            $barangmasuk->delete();
            return redirect()->back()->with('succes', 'data berhasil dihapus');
        }
    
    public function detail(Request $request){
        $kode = $request->kode;
        $barangmasuk = BarangMasuk::with('suplier')->where('kode_bm',$kode)->first();
        $detail = DB::table('dt_barang_masuk')
        ->join('barang','dt_barang_masuk.dt_kode_barang', '=', 'barang.kode_barang')
        ->where('dt_kode_bm',$kode)
        ->select('barang.nama_barang', 'dt_barang_masuk.quantity')
        ->get();

        return view('barangmasuk.detail', compact('barangmasuk','detail'))->render();
    }

    public function show(BarangMasuk $barangMasuk)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(BarangMasuk $barangMasuk)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, BarangMasuk $barangMasuk)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(BarangMasuk $barangMasuk)
    {
        //
    }
}
