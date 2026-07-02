<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Spatie\Activitylog\Models\Activity;

class AuditTrailController extends Controller
{
    public function index(Request $request)
    {
        $query = Activity::with('causer')->latest();

        if ($request->filled('search')) {
            $query->where('description', 'like', "%{$request->search}%");
        }

        if ($request->filled('log_name')) {
            $query->where('log_name', $request->log_name);
        }

        if ($request->filled('user_id')) {
            $query->where('causer_id', $request->user_id);
        }

        if ($request->filled('tanggal_dari') && $request->filled('tanggal_sampai')) {
            $query->whereBetween('created_at', [
                $request->tanggal_dari . ' 00:00:00',
                $request->tanggal_sampai . ' 23:59:59',
            ]);
        }

        $activities = $query->paginate(20)->withQueryString();
        $users      = \App\Models\User::orderBy('name')->get();

        $logNames = Activity::distinct()->pluck('log_name');

        return view('audit-trail.index', compact('activities', 'users', 'logNames'));
    }

    public function show($id)
    {
        $activity = Activity::with('causer')->findOrFail($id);
        return view('audit-trail.show', compact('activity'));
    }
}