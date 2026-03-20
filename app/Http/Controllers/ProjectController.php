<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProjectController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $projects = $user->projects()->with('customer')->latest()->get();
        $customers = $user->customers;
        return view('projects.index', compact('projects', 'customers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'customer_id' => 'required|exists:customers,id',
            'location' => 'nullable|string|max:255',
            'total_contract_value' => 'required|numeric|min:0',
            'down_payment' => 'nullable|numeric|min:0',
            'contract_description' => 'nullable|string',
            'start_date' => 'nullable|date',
        ]);

        Auth::user()->projects()->create($validated);

        return redirect()->back()->with('success', 'تم إنشاء المشروع بنجاح');
    }

    public function show(Project $project)
    {
        if (Auth::id() !== $project->user_id) {
            abort(403);
        }

        $project->load(['customer', 'laborLogs.worker', 'payments']);
        $workers = Auth::user()->workers;

        return view('projects.show', compact('project', 'workers'));
    }

    public function update(Request $request, Project $project)
    {
        if (Auth::id() !== $project->user_id) {
            abort(403);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'customer_id' => 'required|exists:customers,id',
            'location' => 'nullable|string|max:255',
            'total_contract_value' => 'required|numeric|min:0',
            'down_payment' => 'nullable|numeric|min:0',
            'contract_description' => 'nullable|string',
            'status' => 'required|in:active,completed,on_hold',
        ]);

        $project->update($validated);

        return redirect()->back()->with('success', 'تم تحديث بيانات المشروع بنجاح');
    }

    public function destroy(Project $project)
    {
        if (Auth::id() !== $project->user_id) {
            abort(403);
        }

        $project->delete();

        return redirect()->route('projects.index')->with('success', 'تم حذف المشروع بنجاح');
    }
}