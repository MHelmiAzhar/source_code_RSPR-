<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PatientController extends Controller
{
    public function index()
    {
        $patients = Patient::all();
        return view('patients.index', compact('patients'));
    }

    public function create()
    {
        return view('patients.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'age' => 'required|integer',
            'file' => 'nullable|file|mimes:jpg,png,pdf|max:2048',
        ]);

        $patient = new Patient();
        $patient->name = $request->name;
        $patient->age = $request->age;

        if ($request->hasFile('file')) {
            $patient->file_path = $request->file('file')->store('patients');
        }

        $patient->save();

        return redirect()->route('patients.index')->with('success', 'Patient created successfully.');
    }

    public function edit(Patient $patient)
    {
        return view('patients.edit', compact('patient'));
    }

    public function update(Request $request, Patient $patient)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'age' => 'required|integer',
            'file' => 'nullable|file|mimes:jpg,png,pdf|max:2048',
        ]);

        $patient->name = $request->name;
        $patient->age = $request->age;

        if ($request->hasFile('file')) {
            // Delete the old file if it exists
            if ($patient->file_path) {
                Storage::delete($patient->file_path);
            }
            $patient->file_path = $request->file('file')->store('patients');
        }

        $patient->save();

        return redirect()->route('patients.index')->with('success', 'Patient updated successfully.');
    }

    public function destroy(Patient $patient)
    {
        // Delete the file if it exists
        if ($patient->file_path) {
            Storage::delete($patient->file_path);
        }

        $patient->delete();

        return redirect()->route('patients.index')->with('success', 'Patient deleted successfully.');
    }
}