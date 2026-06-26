<?php

namespace App\Http\Controllers;

use App\Models\Matakuliah;
use Illuminate\Http\Request;

class MatakuliahController extends Controller
{
    public function index()
    {
        $matakuliah = Matakuliah::latest()->get();

        return view('matakuliah.index', compact('matakuliah'));
    }

    public function create()
    {
        return view('matakuliah.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama'   => 'required|max:255',
            'dosen'  => 'required|max:255',
            'sks'    => 'required|integer',
            'status' => 'required'
        ]);

        Matakuliah::create([
            'nama'   => $request->nama,
            'dosen'  => $request->dosen,
            'sks'    => $request->sks,
            'status' => $request->status
        ]);

        return redirect()
            ->route('matakuliah.index')
            ->with('success', 'Mata kuliah berhasil ditambahkan.');
    }

    public function show($id)
    {
        $matakuliah = Matakuliah::findOrFail($id);

        return view('matakuliah.detail', compact('matakuliah'));
    }

    public function edit($id)
    {
        $matakuliah = Matakuliah::findOrFail($id);

        return view('matakuliah.edit', compact('matakuliah'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama'   => 'required|max:255',
            'dosen'  => 'required|max:255',
            'sks'    => 'required|integer',
            'status' => 'required'
        ]);

        $matakuliah = Matakuliah::findOrFail($id);

        $matakuliah->update([
            'nama'   => $request->nama,
            'dosen'  => $request->dosen,
            'sks'    => $request->sks,
            'status' => $request->status
        ]);

        return redirect()
            ->route('matakuliah.index')
            ->with('success', 'Data berhasil diubah.');
    }

    public function destroy($id)
    {
        $matakuliah = Matakuliah::findOrFail($id);

        $matakuliah->delete();

        return redirect()
            ->route('matakuliah.index')
            ->with('success', 'Data berhasil dihapus.');
    }
}