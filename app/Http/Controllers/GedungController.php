<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Gedung;
use App\Models\Lantai;

class GedungController extends Controller
{
    public function index()
    {
        $lantais = Lantai::all();

        return view('welcome', compact('lantais'));
    }

    public function adminIndex()
    {
        $gedungs = Gedung::with('lantais')->get();

        return view('admin.gedung.index', compact('gedungs'));
    }

    public function create()
    {
        return view('admin.gedung.create');
    }

    public function store(Request $request)
    {
        $foto = null;

        if ($request->hasFile('foto')) {

            $foto = time() . '.' . $request->foto->extension();

            $request->foto->move(
                public_path('gedung'),
                $foto
            );
        }


        Gedung::create([
            'nama' => $request->nama,
            'harga' => $request->harga,
            'kapasitas' => $request->kapasitas,
            'deskripsi' => $request->deskripsi,
            'foto' => $foto
        ]);

        return redirect('/admin/gedung');
    }

    public function edit($id)
    {
        $gedung = Gedung::findOrFail($id);

        return view('admin.gedung.edit', compact('gedung'));
    }

    public function update(Request $request, $id)
    {
        $gedung = Gedung::findOrFail($id);

        $foto = $gedung->foto;

        if ($request->hasFile('foto')) {

            $foto = time() . '.' . $request->foto->extension();

            $request->foto->move(
                public_path('gedung'),
                $foto
            );
        }

        $gedung->update([
            'nama' => $request->nama,
            'harga' => $request->harga,
            'kapasitas' => $request->kapasitas,
            'deskripsi' => $request->deskripsi,
            'foto' => $foto
        ]);

        return redirect('/admin/gedung');
    }

    public function destroy($id)
    {
        $gedung = Gedung::findOrFail($id);

        $gedung->delete();

        return redirect('/admin/gedung');
    }
}
