<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ScoreEvent;
use Illuminate\Http\Request;

class ScoreEventController extends Controller
{
    public function index(Request $request)
    {
        $query = ScoreEvent::query();

        if ($request->filled('ip')) {
            $query->where('ip_address', 'like', '%' . $request->ip . '%');
        }

        if ($request->filled('rule')) {
            $query->where('rule_name', $request->rule);
        }

        $events = $query->latest()->paginate(15)->withQueryString();
        $rules  = ScoreEvent::select('rule_name')->distinct()->orderBy('rule_name')->pluck('rule_name');

        return view('admin.events', compact('events', 'rules'));
    }
}