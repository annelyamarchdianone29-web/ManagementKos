<?php

namespace App\Http\Controllers;

use App\Models\Penghuni;
use App\Http\Requests\StorePenghuniRequest;
use App\Http\Requests\UpdatePenghuniRequest;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PenghuniController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $penghuni = Penghuni::with('assignPenghuni.kamar')->orderBy('id')->get();
        return view('penghuni.index', compact('penghuni'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('penghuni.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StorePenghuniRequest $request)
    {
        $data = $request->validated();
        $data['email'] = $data['no_hp'] . '@example.com';

        DB::transaction(function () use ($data) {
            $penghuni = Penghuni::create($data);
            $penghuni->assignPenghuni()->create(['kamar_id' => null]);
        });

        return redirect()->route('penghuni.index')
            ->with('success', 'penghuni berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(Penghuni $penghuni)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Penghuni $penghuni)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdatePenghuniRequest $request, Penghuni $penghuni)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Penghuni $penghuni)
    {
        //
    }
}
