<?php

namespace App\Http\Controllers;

use App\Models\FeedStandard;

class FeedStandardController extends Controller
{
    public function index()
    {
        $standards = FeedStandard::orderBy('umur_minggu')->get();
        return view('standards.feed.index', compact('standards'));
    }
}