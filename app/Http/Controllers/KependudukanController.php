<?php

namespace App\Http\Controllers;

use App\Models\Kependudukan;
use App\Models\Agama;
use App\Models\Pekerjaan;
use Illuminate\Http\Request;

class KependudukanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $allKependudukan = Kependudukan::all();
        return view('Kependudukan.index', compact('allKependudukan'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $agama = Agama::all();
        $pekerjaan = Pekerjaan::all();
        return view('Kependudukan.create', compact('agama','pekerjaan'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nik' => 'required|string|max:255|unique:kependudukans,nik',
            'nama' => 'required|string|max:255',
            'alamat' => 'required|string',
            'jenis_kelamin' => 'required|string|max:255',
            'tempat_lahir' => 'required|string|max:255',
            'tanggal_lahir' => 'required|date',
            'agama_id' => 'required|exists:agamas,id',
            'pekerjaan_id' => 'required|exists:pekerjaans,id',
            'pendidikan' => 'required|string|max:255',
        ]);

        Kependudukan::create($request->all());

        return redirect()->route('kependudukan.index')->with('success', 'Kependudukan berhasil ditambahkan.'); 
    }

    /**
     * Display the specified resource.
     */
    public function show(Kependudukan $Kependudukan)
    {
        return view('Kependudukan.show', compact('Kependudukan'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Kependudukan $Kependudukan)
    {
        $agama = Agama::all();
        $pekerjaan = Pekerjaan::all();
        return view('Kependudukan.edit', compact('Kependudukan', 'agama','pekerjaan'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Kependudukan $Kependudukan)
    {
        $request->validate([
            'nik' => 'required|string|max:255|unique:kependudukans,nik,' . $Kependudukan->id,
            'nama' => 'required|string|max:255',
            'alamat' => 'required|string',
            'jenis_kelamin' => 'required|string|max:255',
            'tempat_lahir' => 'required|string|max:255',
            'tanggal_lahir' => 'required|date',
            'agama_id' => 'required|exists:agamas,id',
            'pekerjaan_id' => 'required|exists:pekerjaans,id',
            'pendidikan' => 'required|string|max:255',
        ]);

        $Kependudukan->update($request->all());

        return redirect()->route('kependudukan.index')->with('success', 'Kependudukan berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Kependudukan $Kependudukan)
    {
        $Kependudukan->delete();

        return redirect()->route('kependudukan.index')->with('success', 'Kependudukan berhasil dihapus.');
    }
}
