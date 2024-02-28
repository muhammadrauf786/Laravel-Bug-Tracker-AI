<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\BugTicket;
use App\Services\VisionTriage;
use Illuminate\Support\Facades\Auth;

class BugController extends Controller
{
    public function index()
    {
        $tickets = BugTicket::latest()->get();
        return view('bugs.index', compact('tickets'));
    }

    public function store(Request $request, VisionTriage $triage)
    {
        $request->validate([
            'screenshot' => 'required|image|max:10240',
            'comment' => 'nullable|string|max:500'
        ]);

        $file = $request->file('screenshot');
        $path = $file->store('bugs', 'public');
        $fullPath = storage_path('app/public/' . $path);

        $aiData = $triage->triageBug($fullPath, $request->comment ?? '');

        $ticket = BugTicket::create([
            'user_id' => Auth::id() ?? 1,
            'screenshot_path' => $path,
            'user_comment' => $request->comment,
            'priority' => $aiData['priority'] ?? 'Medium',
            'component' => $aiData['component'] ?? 'Unknown',
            'steps_to_reproduce' => $aiData['steps'] ?? 'N/A',
            'status' => 'Open',
        ]);

        return back()->with('success', "Bug logged with Priority: {$ticket->priority}");
    }
}
