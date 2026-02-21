<?php

namespace App\Http\Controllers;

use App\Models\EggPrice;
use App\Models\Farm;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EggPriceController extends Controller
{
    public function index()
    {
        $prices = EggPrice::whereHas('farm', function ($q) {
            $q->where('user_id', Auth::id());
        })->with('farm')->orderBy('tanggal_berlaku', 'desc')->get();

        return view('prices.egg.index', compact('prices'));
    }

    public function create()
    {
        $farms = Farm::where('user_id', Auth::id())->get();

        if ($farms->isEmpty()) {
            return redirect()->route('farms.create')->with('error', 'Silakan buat Peternakan terlebih dahulu.');
        }

        return view('prices.egg.create', compact('farms'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'farm_id' => 'required|exists:farms,id',
            'tanggal_berlaku' => 'required|date',
            'harga_per_butir' => 'required|numeric|min:0',
        ]);

        $farm = Farm::findOrFail($validated['farm_id']);
        if ($farm->user_id !== Auth::id())
            abort(403);

        EggPrice::create($validated);

        return redirect()->route('egg-prices.index')->with('success', 'Harga telur berhasil disimpan.');
    }

    public function destroy(EggPrice $eggPrice)
    {
        if ($eggPrice->farm->user_id !== Auth::id())
            abort(403);
        $eggPrice->delete();
        return redirect()->route('egg-prices.index')->with('success', 'Harga telur berhasil dihapus.');
    }
}