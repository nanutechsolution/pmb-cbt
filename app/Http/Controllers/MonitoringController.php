<?php

namespace App\Http\Controllers;

use App\Models\UjianSesi;
use Illuminate\View\View;

class MonitoringController extends Controller
{
    public function index(): View
    {
        return view('monitoring.live');
    }
}