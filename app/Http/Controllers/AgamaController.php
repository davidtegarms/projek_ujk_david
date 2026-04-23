<?php

namespace App\Http\Controllers;

use App\Models\Agama;
use Illuminate\Http\Request;

class AgamaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $allAgama = Agama::all();
        return view('agama.index', compact('allAgama'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('agama.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_agama' => 'required|string|max:255',
        ]);

        Agama::create($request->all());

        return redirect()->route('agama.index')->with('success', 'Agama berhasil ditambahkan.'); 
    }

    /**
     * Display the specified resource.
     */
    public function show(Agama $agama)
    {
        return view('agama.show', compact('agama'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Agama $agama)
    {
        return view('agama.edit', compact('agama'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Agama $agama)
    {
        $request->validate([
            'nama_agama' => 'required|string|max:255',
        ]);

        $agama->update($request->all());

        return redirect()->route('agama.index')->with('success', 'Agama berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Agama $agama)
    {
        $agama->delete();

        return redirect()->route('agama.index')->with('success', 'Agama berhasil dihapus.');
    }
}
