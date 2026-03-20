<?php

namespace App\Http\Controllers;

use App\Models\Worker;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WorkerController extends Controller
{
    public function index(Request $request)
    {
        $query = Auth::user()->workers();

        if ($request->filled('search')) {
            $search = $request->get('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('specialty', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        $sort = $request->get('sort', 'latest');

        switch ($sort) {
            case 'oldest':
                $query->orderBy('created_at', 'asc');
                break;
            case 'alpha':
                $query->orderBy('name', 'asc');
                break;
            case 'latest':
            default:
                $query->orderByDesc('created_at')->orderByDesc('id');
                break;
        }

        $workers = $query->paginate(10)->withQueryString();

        return view('workers.index', compact('workers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'specialty' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:20',
            'wage' => 'nullable|numeric|min:0',
        ]);

        Auth::user()->workers()->create($validated);

        return redirect()->route('workers.index')->with('success', 'تم إضافة الفني بنجاح');
    }

    public function update(Request $request, Worker $worker)
    {
        if (Auth::id() !== $worker->user_id) {
            abort(403);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'specialty' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:20',
            'wage' => 'nullable|numeric|min:0',
        ]);

        $worker->update($validated);

        return redirect()->back()->with('success', 'تم تحديث بيانات الفني بنجاح');
    }

    public function show(Worker $worker)
    {
        if (Auth::id() !== $worker->user_id) {
            abort(403);
        }

        $worker->load(['laborLogs.project']);
        return view('workers.show', compact('worker'));
    }

    public function destroy(Worker $worker)
    {
        if (Auth::id() !== $worker->user_id) {
            abort(403);
        }

        $worker->delete();

        return redirect()->route('workers.index')->with('success', 'تم حذف بيانات الفني');
    }
}