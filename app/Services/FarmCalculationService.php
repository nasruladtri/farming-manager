<?php

namespace App\Services;

use App\Models\Batch;
use App\Models\Farm;
use App\Models\FeedStandard;
use App\Models\FeedPrice;
use App\Models\EggPrice;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class FarmCalculationService
{
    /**
     * Hitung umur minggu dan hari berdasarkan tanggal mulai.
     */
    public function calculateAge(Batch $batch, $date = null)
    {
        $targetDate = $date ?Carbon::parse($date) : Carbon::today();
        $startDate = Carbon::parse($batch->tanggal_mulai);

        if ($targetDate->lessThan($startDate)) {
            return ['hari' => 0, 'minggu' => 0];
        }

        $umurHari = $targetDate->diffInDays($startDate);
        $umurMinggu = floor($umurHari / 7);

        return [
            'hari' => $umurHari,
            'minggu' => $umurMinggu
        ];
    }

    /**
     * Hitung populasi aktif.
     */
    public function getActivePopulation(Batch $batch, $date = null)
    {
        $query = $batch->mortalities();

        if ($date) {
            $query->whereDate('tanggal', '<=', $date);
        }

        $totalMati = $query->sum('jumlah');

        return max(0, $batch->jumlah_awal - $totalMati);
    }

    /**
     * Ambil standar pakan (gram/ekor/hari) berdasarkan minggu umur.
     */
    public function getFeedStandardGram($umurMinggu)
    {
        // Fallback jika umurnya melebihi standar maksimum yang ada
        $maxStandard = FeedStandard::max('umur_minggu');

        // Pastikan minimal mencari standar minggu ke-1 jika umur masih 0 minggu (hari ke 0-6)
        $searchWeek = max(1, min($umurMinggu, $maxStandard));

        $standard = FeedStandard::where('umur_minggu', $searchWeek)->first();
        return $standard ? $standard->gram_per_ekor_per_hari : 0;
    }

    /**
     * Hitung kebutuhan pakan (KG) untuk batch di hari tertentu
     */
    public function getFeedRequirement(Batch $batch, $date = null)
    {
        $age = $this->calculateAge($batch, $date);
        $population = $this->getActivePopulation($batch, $date);
        $gram = $this->getFeedStandardGram($age['minggu']);

        return ($population * $gram) / 1000;
    }

    /**
     * Ambil harga pakan atau telur yang berlaku (berdasarkan tanggal)
     */
    public function getActivePrice($farmId, $type, $date = null)
    {
        $targetDate = $date ?Carbon::parse($date) : Carbon::today();

        if ($type === 'feed') {
            $model = FeedPrice::where('farm_id', $farmId);
            $column = 'harga_per_kg';
        }
        else {
            $model = EggPrice::where('farm_id', $farmId);
            $column = 'harga_per_butir';
        }

        $price = $model->whereDate('tanggal_berlaku', '<=', $targetDate)
            ->orderBy('tanggal_berlaku', 'desc')
            ->first();

        return $price ? $price->$column : 0;
    }

    /**
     * Kalkulasi performa harian (Pendapatan, Biaya, Laba)
     */
    public function calculateDailyPerformance(Batch $batch, $date)
    {
        $targetDate = Carbon::parse($date);
        $farmId = $batch->farm_id;

        // Active population & Feed Requirement
        $population = $this->getActivePopulation($batch, $date);
        $age = $this->calculateAge($batch, $date);

        // Production (Telur)
        $production = $batch->eggProductions()->whereDate('tanggal', $targetDate)->first();
        $jumlahTelur = $production ? $production->jumlah_telur : 0;
        $persentaseProduksi = $population > 0 ? ($jumlahTelur / $population) * 100 : 0;

        // Usages (Pakan)
        $usage = $batch->feedUsages()->whereDate('tanggal', $targetDate)->first();
        $kgAktual = $usage ? $usage->kg_aktual : 0;

        // Mortalitas Hari Ini
        $mortalitas = $batch->mortalities()->whereDate('tanggal', $targetDate)->sum('jumlah');

        // Prices
        $hargaTelur = $this->getActivePrice($farmId, 'egg', $date);
        $hargaPakan = $this->getActivePrice($farmId, 'feed', $date);

        // Financials
        $pendapatan = $jumlahTelur * $hargaTelur;
        $biayaPakan = $kgAktual * $hargaPakan;

        $farm = $batch->farm;
        $activeBatchCount = Batch::where('farm_id', $farmId)
            ->where('status', 'aktif')
            ->whereDate('tanggal_mulai', '<=', $targetDate)
            ->count();
        $biayaTetapBatch = $activeBatchCount > 0 ? ($farm->biaya_tetap_harian / $activeBatchCount) : 0;

        $laba = $pendapatan - $biayaPakan - $biayaTetapBatch;

        return [
            'tanggal' => $targetDate->format('Y-m-d'),
            'umur_minggu' => $age['minggu'],
            'umur_hari' => $age['hari'] % 7,
            'populasi_aktif' => $population,
            'mortalitas_hari_ini' => $mortalitas,
            'produksi_telur_butir' => $jumlahTelur,
            'konsumsi_pakan_kg' => $kgAktual,
            'standar_pakan_kg' => round($this->getFeedRequirement($batch, $date), 2),
            'estimasi_pendapatan' => $pendapatan,
            'estimasi_biaya_pakan' => $biayaPakan,
            'biaya_tetap' => $biayaTetapBatch,
            'laba_rugi' => $laba,
            'persentase_produksi' => round($persentaseProduksi, 2),
        ];
    }
}