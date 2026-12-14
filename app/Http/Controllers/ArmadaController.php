<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Armada;

class ArmadaController extends Controller
{
    // READ & SEARCH
    public function index(Request $request)
    {
        $search = $request->search;
        $armadas = Armada::where('nomor_seri', 'like', "%$search%")
                         ->orWhere('merk', 'like', "%$search%")
                         ->get();

        return view('armada.index', compact('armadas', 'search'));
    }

    // CREATE
    public function store(Request $request)
    {
        Armada::create($request->all());
        return redirect()->route('armada.index')->with('success', 'Data armada berhasil ditambah!');
    }

    // EDIT
    public function edit($id)
    {
        $armada = Armada::where('nomor_seri', $id)->firstOrFail();
        return view('armada.edit', compact('armada'));
    }

    // UPDATE
    public function update(Request $request, $id)
    {
        $armada = Armada::where('nomor_seri', $id)->firstOrFail();
        $armada->update($request->except(['_token', '_method']));

        return redirect()->route('armada.index')->with('success', 'Data armada berhasil diperbarui!');
    }

    // DELETE
    public function destroy($id)
    {
        Armada::where('nomor_seri', $id)->delete();
        return redirect()->route('armada.index')->with('success', 'Data armada berhasil dihapus!');
    }
}