<?php

namespace App\Http\Controllers;

use App\Models\AlatOlahraga;
use Illuminate\Http\Request;

class AlatOlahragaController extends Controller
{
    // Dashboard admin: list alat
    public function index()
    {
        $alat = AlatOlahraga::all();
        return view('admin.alat.index', compact('alat'));
    }

    public function create()
    {
        return view('admin.alat.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_barang'   => 'required',
            'status_barang' => 'required',
            'jumlah_barang' => 'required|integer',
            'gambar_barang' => 'nullable|image|mimes:jpg,png,jpeg'
        ]);

        if ($request->hasFile('gambar_barang')) {
            $data['gambar_barang'] = $request->file('gambar_barang')->store('images', 'public');
        }

        AlatOlahraga::create($data);

        return redirect()->route('alat.index')->with('success', 'Barang berhasil ditambahkan!');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(AlatOlahraga $alatOlahraga)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, AlatOlahraga $alatOlahraga)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(AlatOlahraga $alatOlahraga)
    {
        //
    }
}
