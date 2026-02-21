<?php

namespace App\Http\Controllers;

use App\Models\HealthRecord;
use App\Models\Batch;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HealthRecordController extends Controller
{
    public function index()
    {
        $records = HealthRecord::whereHas('batch.farm', function ($q) {
            $q->where('user_id', Auth::id());
        })->with('batch.farm')->orderBy('tanggal', 'desc')->get();

        return view('health-records.index', compact('records'));
    }

    public function create()
    {
        $batches = Batch::whereHas('farm', function ($q) {
            $q->where('user_id', Auth::id());
        })->where('status', 'aktif')->get();

        if ($batches->isEmpty()) {
            return redirect()->route('batches.create')->with('error', 'Silakan buat Batch aktif terlebih dahulu.');
        }

        return view('health-records.create', compact('batches'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'batch_id' => 'required|exists:batches,id',
            'tanggal' => 'required|date',
            'gejala' => 'required|string',
            'penanganan' => 'nullable|string',
            'catatan' => 'nullable|string',
        ]);

        $batch = Batch::findOrFail($validated['batch_id']);
        if ($batch->farm->user_id !== Auth::id())
            abort(403);

        HealthRecord::create($validated);

        return redirect()->route('health-records.index')->with('success', 'Data rekam medis berhasil disimpan.');
    }

    public function destroy(HealthRecord $healthRecord)
    {
        if ($healthRecord->batch->farm->user_id !== Auth::id())
            abort(403);
        $healthRecord->delete();
        return redirect()->route('health-records.index')->with('success', 'Data rekam medis berhasil dihapus.');
    }
}