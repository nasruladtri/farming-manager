<?php

namespace App\Http\Controllers;

use App\Models\FeedUsage;
use App\Models\Batch;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FeedUsageController extends Controller
{
    public function index()
    {
        $usages = FeedUsage::whereHas('batch.farm', function ($q) {
            $q->where('user_id', Auth::id());
        })->with('batch.farm')->orderBy('tanggal', 'desc')->get();

        return view('feed-usages.index', compact('usages'));
    }

    public function create()
    {
        $batches = Batch::whereHas('farm', function ($q) {
            $q->where('user_id', Auth::id());
        })->where('status', 'aktif')->get();

        if ($batches->isEmpty()) {
            return redirect()->route('batches.create')->with('error', 'Silakan buat Batch aktif terlebih dahulu.');
        }

        return view('feed-usages.create', compact('batches'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'batch_id' => 'required|exists:batches,id',
            'tanggal' => 'required|date',
            'kg_aktual' => 'required|numeric|min:0',
            'catatan' => 'nullable|string',
        ]);

        $batch = Batch::findOrFail($validated['batch_id']);
        if ($batch->farm->user_id !== Auth::id())
            abort(403);

        FeedUsage::create($validated);

        return redirect()->route('feed-usages.index')->with('success', 'Data pemakaian pakan berhasil disimpan.');
    }

    public function destroy(FeedUsage $feedUsage)
    {
        if ($feedUsage->batch->farm->user_id !== Auth::id())
            abort(403);
        $feedUsage->delete();
        return redirect()->route('feed-usages.index')->with('success', 'Data pemakaian pakan berhasil dihapus.');
    }
}