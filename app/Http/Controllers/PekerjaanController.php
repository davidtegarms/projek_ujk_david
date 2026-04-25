<?php

namespace App\Http\Controllers;

use App\Models\Pekerjaan;
use Illuminate\Http\Request;

class PekerjaanController extends Controller
{
    public function index()
    {
        $allPekerjaan = Pekerjaan::all();
        return view('pekerjaan.index', compact('allPekerjaan'));
    }

    public function create()
    {
        return view('pekerjaan.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_pekerjaan' => 'required|string|max:255',
        ]);

        Pekerjaan::create($request->all());

        return redirect()->route('pekerjaan.index')->with('success','Data berhasil ditambahkan');
    }

    public function show(Pekerjaan $pekerjaan)
    {
        return view('pekerjaan.show', compact('pekerjaan'));
    }

    public function edit(Pekerjaan $pekerjaan)
    {
        return view('pekerjaan.edit', compact('pekerjaan'));
    }

    public function update(Request $request, Pekerjaan $pekerjaan)
    {
        $request->validate([
            'nama_pekerjaan' => 'required|string|max:255',
        ]);

        $pekerjaan->update($request->all());

        return redirect()->route('pekerjaan.index')->with('success','Data berhasil diupdate');
    }

    public function destroy(Pekerjaan $pekerjaan)
    {
        $pekerjaan->delete();

        return redirect()->route('pekerjaan.index')->with('success','Data berhasil dihapus');
    }
}