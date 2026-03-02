<?php

namespace App\Http\Controllers\SBU;

use App\Http\Controllers\Controller;

class DashboardController extends Controller
{
    public function index()
    {
        return view('sbu.dashboard');
    }
}
