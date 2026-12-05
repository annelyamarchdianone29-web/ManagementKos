<?php

namespace App\Http\Controllers;

use App\Models\AssignPenghuni;
use App\Http\Requests\StoreAssignPenghuniRequest;
use App\Http\Requests\UpdateAssignPenghuniRequest;
use App\Models\Kamar;
use Illuminate\Support\Facades\DB;

class AssignPenghuniController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreAssignPenghuniRequest $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(AssignPenghuni $assignPenghuni)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(AssignPenghuni $assignPenghuni)
    {
        $assignPenghuni->load('penghuni', 'kamar');
        $kamar = Kamar::tersedia()->orderBy('nomor_kamar')->get();
        return view('assignPenghuni.edit', compact('assignPenghuni', 'kamar'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateAssignPenghuniRequest $request, AssignPenghuni $assignPenghuni)
    {
        $request->validate(['kamar_id' => 'required|exists:m_kamar,id']);

        try {
            DB::transaction(function () use ($request, $assignPenghuni) {
                $assign = AssignPenghuni::lockForUpdate()->findOrFail($assignPenghuni->id);

                $kamarBaru = Kamar::tersedia()
                    ->where('id', $request->kamar_id)
                    ->lockForUpdate()
                    ->first();

                if (!$kamarBaru) {
                    throw new \Exception('Kamar sudah terisi atau tidak aktif.');
                }

                if ($assign->kamar_id) {                       // pindah kamar
                    Kamar::whereKey($assign->kamar_id)->update(['status_kamar' => 0]);
                }

                $assign->update(['kamar_id' => $kamarBaru->id]);
                $kamarBaru->update(['status_kamar' => 1]);

                $assignPenghuni->pembayaran()->create([               // tagihan baru
                    'nominal_pembayaran' => $kamarBaru->harga,
                    'status' => 0,
                ]);
            });
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()->route('penghuni.index')->with('success', 'Kamar berhasil di-assign');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(AssignPenghuni $assignPenghuni)
    {
        //
    }
}
