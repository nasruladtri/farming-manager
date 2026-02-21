<?php

namespace App\Http\Controllers;

use App\Models\VaccineSchedule;

class VaccineScheduleController extends Controller
{
    public function index()
    {
        $schedules = VaccineSchedule::orderBy('umur_hari')->get();
        return view('standards.vaccine.index', compact('schedules'));
    }
}