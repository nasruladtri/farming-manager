<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Farm;
use App\Models\Batch;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $userId = Auth::id();

        $totalFarms = Farm::where('user_id', $userId)->count();
        $activeBatches = Batch::whereHas('farm', function ($q) use ($userId) {
            $q->where('user_id', $userId);
        })->where('status', 'aktif')->count();

        $totalPopulation = Batch::whereHas('farm', function ($q) use ($userId) {
            $q->where('user_id', $userId);
        })->where('status', 'aktif')->sum('jumlah_awal'); // Simple estimate

        return view('dashboard', compact('totalFarms', 'activeBatches', 'totalPopulation'));
    }
}