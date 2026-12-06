<?php

namespace App\Http\Controllers;

use App\Models\Kamar;
use App\Http\Requests\StoreKamarRequest;
use App\Http\Requests\UpdateKamarRequest;

class KamarController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $kamar = Kamar::orderBy('nomor_kamar')->get();
        return view('kamar.index', compact('kamar'));
    }

    public function toggle(Kamar $kamar)
    {
        if ($kamar->is_active == Kamar::AKTIF && $kamar->status_kamar == Kamar::TERISI) {
            return back()->with('error', 'Kamar sedang ditempati, tidak bisa dinonaktifkan.');
        }


        $kamar->update([
            'is_active' => $kamar->is_active == Kamar::AKTIF ? Kamar::NONAKTIF : Kamar::AKTIF,
        ]);

        return back()->with('success', $kamar->is_active == Kamar::NONAKTIF
            ? 'kamar berhasil dinonaktifkan'
            : 'kamar berhasil diaktifkan');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('kamar.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreKamarRequest $request)
    {
        Kamar::create($request->validated());

        return redirect()->route('kamar.index')
            ->with('success', 'kamar berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(Kamar $kamar)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Kamar $kamar)
    {
        return view('kamar.edit', compact('kamar'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateKamarRequest $request, Kamar $kamar)
    {
        $kamar->update($request->validated());

        return redirect()->route('kamar.index')
            ->with('success', 'Kamar Berhasil Diperbaharui');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Kamar $kamar)
    {
        //
    }
}
