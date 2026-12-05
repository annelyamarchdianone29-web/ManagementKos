<?php

namespace App\Http\Controllers;

use App\Models\Kamar;
use App\Models\Pembayaran;
use App\Models\Penghuni;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Display a listing of the resource.
     */
   public function index()
    {
        $kamarReady = Kamar::tersedia()->count();
        $kamarTerisi = Kamar::where('status_kamar', 1)->count();
        $totalPenghuni = Penghuni::count();
        $tunggakan = Pembayaran::where('status', 0)->sum('nominal_pembayaran');

        $pembayaran = Pembayaran::with('assignPenghuni.penghuni', 'assignPenghuni.kamar')
            ->where('status', 0)
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard.index', compact('kamarReady', 'kamarTerisi', 'totalPenghuni', 'tunggakan', 'pembayaran'));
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
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
