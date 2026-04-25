<?php

namespace App\Http\Controllers;

use App\Models\Petugas;
use Illuminate\Http\Request;

class PetugasController extends Controller
{
    public function index(){
        $data = Petugas::all();
        return view('petugas.index', compact('data'));
    }

    public function create(){
        return view('petugas.create');
    }

    public function store(Request $request)
{
    $request->validate([
        'nama'     => 'required|string|max:255',
        'email'    => 'required|email|unique:petugas,email',
        'password' => 'required|min:6|confirmed',
    ]);

    $data = $request->only(['nama', 'email']);
    $data['password'] = bcrypt($request->password);

    Petugas::create($data);

    return redirect()->route('petugas.index')
                     ->with('success', 'Petugas berhasil ditambahkan!');
}

    public function edit($id){
    $petugas = Petugas::findOrFail($id); // ganti $data → $petugas
    return view('petugas.edit', compact('petugas')); // ganti 'data' → 'petugas'
}

    public function update(Request $request, $id)
{
    $data = Petugas::findOrFail($id);

    $request->validate([
        'nama'     => 'required|string|max:255',
        'email'    => 'required|email|unique:petugas,email,' . $id,
        'password' => 'nullable|min:6|confirmed',
    ]);

    $update = $request->only(['nama', 'email']); // jangan pakai all()

    if ($request->filled('password')) {
        $update['password'] = bcrypt($request->password);
    }

    $data->update($update);

    return redirect()->route('petugas.index')
                     ->with('success', 'Petugas berhasil diupdate!');
}

    public function destroy($id){
        Petugas::destroy($id);
        return redirect()->route('petugas.index');
    }
}
