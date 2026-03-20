<?php

namespace App\Http\Controllers;

use App\Models\LaborLog;
use App\Models\Project;
use App\Models\Worker;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LaborLogController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        $laborLogs = $user->laborLogs()
            ->with(['project', 'worker'])
            ->latest('log_date')
            ->paginate(15);

        $projects = $user->projects()->where('status', 'active')->get();
        $workers = $user->workers;

        return view('labor_logs.index', compact('laborLogs', 'projects', 'workers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'project_id' => 'required|exists:projects,id',
            'worker_id' => 'required|exists:workers,id',
            'log_date' => 'required|date',
            'wage' => 'required|numeric|min:0',
            'description' => 'nullable|string|max:255',
        ]);

        Auth::user()->laborLogs()->create($validated);

        return redirect()->back()->with('success', 'تم تسجيل يومية العمل بنجاح');
    }

    public function update(Request $request, LaborLog $laborLog)
    {
        if (Auth::id() !== $laborLog->user_id) {
            abort(403);
        }

        $validated = $request->validate([
            'project_id' => 'required|exists:projects,id',
            'worker_id' => 'required|exists:workers,id',
            'log_date' => 'required|date',
            'wage' => 'required|numeric|min:0',
            'description' => 'nullable|string|max:255',
        ]);

        $laborLog->update($validated);

        return redirect()->back()->with('success', 'تم تحديث السجل بنجاح');
    }

    public function destroy(LaborLog $laborLog)
    {
        if (Auth::id() !== $laborLog->user_id) {
            abort(403);
        }

        $laborLog->delete();

        return redirect()->back()->with('success', 'تم حذف السجل بنجاح');
    }
    
}