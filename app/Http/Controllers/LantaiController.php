<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Lantai;
use App\Models\Booking;

class LantaiController extends Controller
{
    public function index()
    {
        $lantais = Lantai::with('gedung')->get();

        return view('admin.lantai.index', compact('lantais'));
    }

    public function create()
    {
        return view('admin.lantai.create');
    }

    public function store(Request $request)
    {
        Lantai::create([
            'gedung_id' => 1,
            'nama' => $request->nama,
            'nomor_lantai' => $request->nomor_lantai,
            'harga' => $request->harga,
            'kapasitas' => $request->kapasitas,
            'deskripsi' => $request->deskripsi,
            'foto' => $request->foto,
            'status' => 'tersedia'
        ]);

        return redirect('/admin/lantai');
    }

    public function edit($id)
    {
        $lantai = Lantai::findOrFail($id);

        return view('admin.lantai.edit', compact('lantai'));
    }

    public function update(Request $request, $id)
    {
        $lantai = Lantai::findOrFail($id);

        $lantai->update([
            'nama' => $request->nama,
            'nomor_lantai' => $request->nomor_lantai,
            'harga' => $request->harga,
            'kapasitas' => $request->kapasitas,
            'deskripsi' => $request->deskripsi,
            'foto' => $request->foto,
            'status' => $request->status ?? 'tersedia'
        ]);

        return redirect('/admin/lantai');
    }

    public function destroy($id)
    {
        $cek = Booking::where('lantai_id', $id)->count();

        if ($cek > 0) {
            return redirect('/admin/lantai')
                ->with('success', 'Lantai tidak bisa dihapus karena sudah memiliki booking');
        }

        Lantai::findOrFail($id)->delete();

        return redirect('/admin/lantai')
            ->with('success', 'Data berhasil dihapus');
    }
}
