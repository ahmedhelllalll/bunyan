<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Project;
use App\Models\Worker;
use App\Models\Customer;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $projects_count = Project::count();
        $workers_count = Worker::count();
        $customers_count = Customer::count();

        $monthly_expenses = 0;

        $recent_projects = Project::with('customer')
            ->latest()
            ->take(5)
            ->get();

        $recent_workers = Worker::latest()
            ->take(5)
            ->get();

        return view('dashboard', compact(
            'projects_count',
            'workers_count',
            'customers_count',
            'monthly_expenses',
            'recent_projects',
            'recent_workers'
        ));
    }
}