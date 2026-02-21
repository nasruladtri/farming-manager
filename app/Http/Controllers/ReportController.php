<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Batch;
use App\Services\FarmCalculationService;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class ReportController extends Controller
{
    protected $calcService;

    public function __construct(FarmCalculationService $calcService)
    {
        $this->calcService = $calcService;
    }

    public function index(Request $request)
    {
        $batches = Batch::whereHas('farm', function ($q) {
            $q->where('user_id', Auth::id());
        })->get();

        $selectedBatchId = $request->input('batch_id');
        $startDate = $request->input('start_date', Carbon::now()->subDays(7)->format('Y-m-d'));
        $endDate = $request->input('end_date', Carbon::now()->format('Y-m-d'));

        $reports = [];
        $selectedBatch = null;

        if ($selectedBatchId) {
            $selectedBatch = Batch::with('farm')->findOrFail($selectedBatchId);
            if ($selectedBatch->farm->user_id !== Auth::id())
                abort(403);

            $currentDate = Carbon::parse($startDate);
            $lastDate = Carbon::parse($endDate);

            while ($currentDate->lte($lastDate)) {
                $dateStr = $currentDate->format('Y-m-d');
                $reports[] = $this->calcService->calculateDailyPerformance($selectedBatch, $dateStr);
                $currentDate->addDay();
            }
        }

        return view('reports.index', compact('batches', 'selectedBatchId', 'selectedBatch', 'reports', 'startDate', 'endDate'));
    }

    public function exportCsv(Request $request)
    {
        $selectedBatchId = $request->input('batch_id');
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');

        if (!$selectedBatchId || !$startDate || !$endDate) {
            return redirect()->back()->with('error', 'Pilih batch dan rentang tanggal untuk export.');
        }

        $batch = Batch::with('farm')->findOrFail($selectedBatchId);
        if ($batch->farm->user_id !== Auth::id())
            abort(403);

        $currentDate = Carbon::parse($startDate);
        $lastDate = Carbon::parse($endDate);

        $filename = "laporan_{$batch->nama_batch}_{$startDate}_{$endDate}.csv";

        $headers = [
            "Content-type" => "text/csv",
            "Content-Disposition" => "attachment; filename=$filename",
            "Pragma" => "no-cache",
            "Cache-Control" => "must-revalidate, post-check=0, pre-check=0",
            "Expires" => "0"
        ];

        $columns = [
            'Tanggal', 'Umur', 'Ayam Hidup', 'Mati/Afkir',
            'Produksi Telur (Butir)', 'Pakan Aktual (KG)', 'Standar Pakan (KG)',
            'Pendapatan Terestimasi', 'Biaya Pakan', 'Biaya Tetap', 'Laba/Rugi'
        ];

        $callback = function () use ($batch, $currentDate, $lastDate, $columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);

            while ($currentDate->lte($lastDate)) {
                $dateStr = $currentDate->format('Y-m-d');
                $perf = $this->calcService->calculateDailyPerformance($batch, $dateStr);

                $row = [
                    $perf['tanggal'],
                    $perf['umur_minggu'] . ' mg ' . $perf['umur_hari'] . ' hr',
                    $perf['populasi_aktif'],
                    $perf['mortalitas_hari_ini'],
                    $perf['produksi_telur_butir'],
                    $perf['konsumsi_pakan_kg'],
                    $perf['standar_pakan_kg'],
                    $perf['estimasi_pendapatan'],
                    $perf['estimasi_biaya_pakan'],
                    $perf['biaya_tetap'],
                    $perf['laba_rugi'],
                ];
                fputcsv($file, $row);
                $currentDate->addDay();
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}