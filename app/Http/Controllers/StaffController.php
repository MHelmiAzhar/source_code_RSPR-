<?php

namespace App\Http\Controllers;

use App\Models\Registration;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StaffController extends Controller
{
    public function index()
    {
        $registrations = Registration::all();
        return view('registrations.index', compact('registrations'));
    }

    public function create()
    {
        return view('registrations.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'patient_name' => 'required|string|max:255',
            'patient_email' => 'required|email|unique:patients,email',
            'file' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
        ]);

        $registration = new Registration();
        $registration->patient_name = $request->patient_name;
        $registration->patient_email = $request->patient_email;

        if ($request->hasFile('file')) {
            $registration->file_path = $request->file('file')->store('uploads', 'public');
        }

        $registration->save();

        return redirect()->route('registrations.index')->with('success', 'Registration created successfully.');
    }

    public function edit($id)
    {
        $registration = Registration::findOrFail($id);
        return view('registrations.edit', compact('registration'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'patient_name' => 'required|string|max:255',
            'patient_email' => 'required|email',
            'file' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
        ]);

        $registration = Registration::findOrFail($id);
        $registration->patient_name = $request->patient_name;
        $registration->patient_email = $request->patient_email;

        if ($request->hasFile('file')) {
            $registration->file_path = $request->file('file')->store('uploads', 'public');
        }

        $registration->save();

        return redirect()->route('registrations.index')->with('success', 'Registration updated successfully.');
    }

    public function destroy($id)
    {
        $registration = Registration::findOrFail($id);
        $registration->delete();

        return redirect()->route('registrations.index')->with('success', 'Registration deleted successfully.');
    }
}