<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ActivityLog;

class ActivityLogController extends Controller
{
    // 📌 Get all logs
    public function index()
    {
        return response()->json(
            \App\Models\ActivityLog::latest()->take(5)->get()
        );
    }

    // 📌 Store new log
    public function store(Request $request)
    {
        $request->validate([
            'action' => 'required|string',
            'module' => 'required|string',
            'description' => 'nullable|string',
            'user' => 'nullable|string',
        ]);

        $log = ActivityLog::create([
            'action' => $request->action,
            'module' => $request->module,
            'description' => $request->description,
            'user' => $request->user,
        ]);

        return response()->json($log, 201);
    }

    // 📌 Show single log (optional)
    public function show($id)
    {
        $log = ActivityLog::findOrFail($id);
        return response()->json($log);
    }

    // 📌 Delete log (optional)
    public function destroy($id)
    {
        ActivityLog::destroy($id);
        return response()->json(['message' => 'Deleted successfully']);
    }
}