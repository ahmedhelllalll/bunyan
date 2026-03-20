<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CustomerController extends Controller
{
    public function index(Request $request)
    {
        $query = Auth::user()->customers();

        if ($request->filled('search')) {
            $search = $request->get('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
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

        $customers = $query->paginate(10)->withQueryString();

        return view('customers.index', compact('customers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
        ]);

        $customer = Auth::user()->customers()->create($validated);

        // التعديل الجوهري هنا
        if ($request->wantsJson() || $request->ajax()) {
            return response()->json($customer);
        }

        return redirect()->route('customers.index')->with('success', 'تم إضافة العميل بنجاح');
    }

    public function update(Request $request, Customer $customer)
    {
        if (Auth::id() !== $customer->user_id) {
            abort(403);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
        ]);

        $customer->update($validated);

        return redirect()->back()->with('success', 'تم تحديث بيانات العميل بنجاح');
    }

    public function show(Customer $customer)
    {
        if (Auth::id() !== $customer->user_id) {
            abort(403);
        }

        $customer->load('projects');
        return view('customers.show', compact('customer'));
    }

    public function destroy(Customer $customer)
    {
        if (Auth::id() !== $customer->user_id) {
            abort(403);
        }

        $customer->delete();

        return redirect()->route('customers.index')->with('success', 'تم حذف بيانات العميل');
    }
}