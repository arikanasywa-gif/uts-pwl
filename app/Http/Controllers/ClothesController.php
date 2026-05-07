<?php

namespace App\Http\Controllers;

use App\Models\Clothes;
use Illuminate\Http\Request;

class ClothesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $clothes = Clothes::latest()->paginate(10);

        return view('clothes.index', compact('clothes'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('clothes.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_pakaian' => 'required',
            'ukuran' => 'required',
            'stok' => 'required|integer|min:0',
            'harga' => 'required|numeric|min:0',
        ]);

        Clothes::create([
            'nama_pakaian' => $request->nama_pakaian,
            'ukuran' => $request->ukuran,
            'stok' => $request->stok,
            'harga' => $request->harga,
        ]);

        return redirect()->route('clothes.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Clothes $clothes)
    {
        return view('clothes.show', compact('clothes'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Clothes $clothes)
    {
        return view('clothes.edit', compact('clothes'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Clothes $clothes)
    {
        $request->validate([
            'nama_pakaian' => 'required',
            'ukuran' => 'required',
            'stok' => 'required|integer|min:0',
            'harga' => 'required|numeric|min:0',
        ]);

        $clothes->update([
            'nama_pakaian' => $request->nama_pakaian,
            'ukuran' => $request->ukuran,
            'stok' => $request->stok,
            'harga' => $request->harga,
        ]);

        return redirect()->route('clothes.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Clothes $clothes)
    {
        $clothes->delete();

        return redirect()->route('clothes.index');
    }

    public function editStock(Clothes $clothes)
    {
        return view('clothes.edit-stock', compact('clothes'));
    }

    public function updateStock(Request $request, Clothes $clothes)
    {
        $request->validate([
            'stok' => 'required|integer|min:0'
        ]);

        $clothes->update([
            'stok' => $request->stok
        ]);

        return redirect()->route('clothes.index');
    }
}
