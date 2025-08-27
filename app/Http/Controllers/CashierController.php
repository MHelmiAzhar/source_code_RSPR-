<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use Illuminate\Http\Request;

class CashierController extends Controller
{
    public function index()
    {
        $payments = Payment::all();
        return view('cashier.index', compact('payments'));
    }

    public function create()
    {
        return view('cashier.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric',
            'patient_id' => 'required|exists:patients,id',
            'description' => 'nullable|string',
        ]);

        Payment::create($request->all());

        return redirect()->route('cashier.index')->with('success', 'Payment processed successfully.');
    }

    public function edit($id)
    {
        $payment = Payment::findOrFail($id);
        return view('cashier.edit', compact('payment'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'amount' => 'required|numeric',
            'description' => 'nullable|string',
        ]);

        $payment = Payment::findOrFail($id);
        $payment->update($request->all());

        return redirect()->route('cashier.index')->with('success', 'Payment updated successfully.');
    }

    public function destroy($id)
    {
        $payment = Payment::findOrFail($id);
        $payment->delete();

        return redirect()->route('cashier.index')->with('success', 'Payment deleted successfully.');
    }
}