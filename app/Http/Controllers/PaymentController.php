<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PaymentController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'project_id' => 'required|exists:projects,id',
            'amount' => 'required|numeric|min:0.01',
            'payment_date' => 'required|date',
            'description' => 'nullable|string|max:255',
        ]);

        // التأكد أن المشروع يخص المستخدم الحالي قبل إضافة دفعة له
        $project = Auth::user()->projects()->findOrFail($request->project_id);

        $project->payments()->create([
            'user_id' => Auth::id(),
            'amount' => $validated['amount'],
            'payment_date' => $validated['payment_date'],
            'description' => $validated['description'],
        ]);

        return redirect()->back()->with('success', 'تم تسجيل الدفعة بنجاح');
    }

    public function destroy(Payment $payment)
    {
        if (Auth::id() !== $payment->user_id) {
            abort(403);
        }

        $payment->delete();

        return redirect()->back()->with('success', 'تم حذف الدفعة');
    }
}