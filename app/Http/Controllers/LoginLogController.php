<?php

namespace App\Http\Controllers;

use App\Models\LoginLog;
use Illuminate\Http\Request;

class LoginLogController extends Controller
{
    public function index(Request $request)
    {
        $query = LoginLog::query();

        if ($request->filled('username')) {
            $query->where('username_tried', 'like', '%' . $request->username . '%');
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('date')) {
            $query->whereDate('logged_at', $request->date);
        }

        $logs = $query
            ->latest('logged_at')
            ->paginate(10)
            ->withQueryString();

        return view('logs.index', compact('logs'));
    }
}