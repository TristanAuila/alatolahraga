<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AlatOlahraga;    
use App\Models\Peminjaman;      

class PeminjamanController extends Controller
{
public function welcome() {
    $alat = AlatOlahraga::all();
    return view('user.index', compact('alat'));
}

public function create($id) {
    $barang = AlatOlahraga::findOrFail($id);
    return view('user.pinjam', compact('barang'));
}

public function store(Request $request) {
    Peminjaman::create($request->all() + ['status' => 'pending']);
    return redirect('/')->with('success','Peminjaman berhasil!');
}

public function index() {
    $peminjamen = Peminjaman::all(); // plural
    return view('admin.peminjaman.index', compact('peminjamen'));
}

public function approve($id) {
    $p = Peminjaman::findOrFail($id);
    $p->status = 'approved';
    $p->save();
    return back();
}

public function decline($id) {
    $p = Peminjaman::findOrFail($id);
    $p->status = 'declined';
    $p->save();
    return back();
}
}
