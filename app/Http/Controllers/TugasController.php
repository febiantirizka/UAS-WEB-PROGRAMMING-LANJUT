<?php

namespace App\Http\Controllers;

use App\Models\Tugas;
use Illuminate\Http\Request;

class TugasController extends Controller
{
    /**
     * Menampilkan daftar tugas
     */
    public function index()
    {
        $tugas = Tugas::orderBy('created_at', 'desc')->get();

        return view('tugas.index', compact('tugas'));
    }

    /**
     * Form tambah tugas
     */
    public function create()
    {
        return view('tugas.create');
    }

    /**
     * Simpan tugas baru
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul'        => 'required|string|max:255',
            'mata_kuliah'  => 'required|string|max:255',
            'deskripsi'    => 'nullable|string',
            'deadline'     => 'required|date',
            'prioritas'    => 'required|string',
            'status'       => 'required|string',
        ]);

        Tugas::create($validated);

        return redirect()
            ->route('tugas.index')
            ->with('success', 'Tugas berhasil ditambahkan.');
    }

    /**
     * Detail tugas
     */
    public function show($id)
    {
        $tugas = Tugas::findOrFail($id);

        return view('tugas.detail', compact('tugas'));
    }

    /**
     * Form edit tugas
     */
    public function edit($id)
    {
        $tugas = Tugas::findOrFail($id);

        return view('tugas.edit', compact('tugas'));
    }

    /**
     * Update tugas
     */
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'judul'        => 'required|string|max:255',
            'mata_kuliah'  => 'required|string|max:255',
            'deskripsi'    => 'nullable|string',
            'deadline'     => 'required|date',
            'prioritas'    => 'required|string',
            'status'       => 'required|string',
        ]);

        $tugas = Tugas::findOrFail($id);

        $tugas->update($validated);

        return redirect()
            ->route('tugas.index')
            ->with('success', 'Data berhasil diubah.');
    }

    /**
     * Hapus tugas
     */
    public function destroy($id)
    {
        $tugas = Tugas::findOrFail($id);

        $tugas->delete();

        return redirect()
            ->route('tugas.index')
            ->with('success', 'Data berhasil dihapus.');
    }
}