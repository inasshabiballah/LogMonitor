<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

class RuleController extends Controller
{
    public function index()
    {
        return view('admin.rules', [
            'rules'      => config('logmonitor.rules'),
            'thresholds' => config('logmonitor.thresholds'),
            'windows'    => config('logmonitor.windows'),
            'decay'      => config('logmonitor.decay'),
        ]);
    }
}