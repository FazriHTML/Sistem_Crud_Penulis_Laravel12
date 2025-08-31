<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PenulisModel;

class PenulisController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $penulis = PenulisModel::paginate(10);
        return view('penulis.index', compact('penulis'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('penulis.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_penulis' => 'required|string|max:255',
            'email' => 'required|email|unique:penulis,email',
            'nomor_wa' => 'required|string|max:15',
        ]);

        PenulisModel::create([
            'nama_penulis' => $request->nama_penulis,
            'email' => $request->email,
            'nomor_wa' => $request->nomor_wa,
            'create_at' => now(),
            'update_at' => now(),
        ]);

        return redirect()->route('penulis.index')
            ->with('success', 'Penulis berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $penulis = PenulisModel::findOrFail($id);
        return view('penulis.show', compact('penulis'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $penulis = PenulisModel::findOrFail($id);
        return view('penulis.edit', compact('penulis'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'nama_penulis' => 'required|string|max:255',
            'email' => 'required|email|unique:penulis,email,' . $id . ',id_penulis',
            'nomor_wa' => 'required|string|max:15',
        ]);

        $penulis = PenulisModel::findOrFail($id);
        $penulis->update([
            'nama_penulis' => $request->nama_penulis,
            'email' => $request->email,
            'nomor_wa' => $request->nomor_wa,
            'update_at' => now(),
        ]);

        return redirect()->route('penulis.index')
            ->with('success', 'Data penulis berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $penulis = PenulisModel::findOrFail($id);
        $penulis->delete();

        return redirect()->route('penulis.index')
            ->with('success', 'Penulis berhasil dihapus.');
    }
}