<?php

namespace App\Http\Controllers;

use App\Models\FeedPrice;
use App\Models\Farm;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FeedPriceController extends Controller
{
    public function index()
    {
        $prices = FeedPrice::whereHas('farm', function ($q) {
            $q->where('user_id', Auth::id());
        })->with('farm')->orderBy('tanggal_berlaku', 'desc')->get();

        return view('prices.feed.index', compact('prices'));
    }

    public function create()
    {
        $farms = Farm::where('user_id', Auth::id())->get();

        if ($farms->isEmpty()) {
            return redirect()->route('farms.create')->with('error', 'Silakan buat Peternakan terlebih dahulu.');
        }

        return view('prices.feed.create', compact('farms'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'farm_id' => 'required|exists:farms,id',
            'tanggal_berlaku' => 'required|date',
            'harga_per_kg' => 'required|numeric|min:0',
        ]);

        $farm = Farm::findOrFail($validated['farm_id']);
        if ($farm->user_id !== Auth::id())
            abort(403);

        FeedPrice::create($validated);

        return redirect()->route('feed-prices.index')->with('success', 'Harga pakan berhasil disimpan.');
    }

    public function destroy(FeedPrice $feedPrice)
    {
        if ($feedPrice->farm->user_id !== Auth::id())
            abort(403);
        $feedPrice->delete();
        return redirect()->route('feed-prices.index')->with('success', 'Harga pakan berhasil dihapus.');
    }
}