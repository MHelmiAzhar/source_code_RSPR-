<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DoctorController extends Controller
{
    public function dashboard()
    {
        return view('doctor.dashboard');
    }

    public function viewPatients()
    {
        $patients = Patient::all();
        return view('patients.index', compact('patients'));
    }

    public function showPatient($id)
    {
        $patient = Patient::findOrFail($id);
        return view('patients.edit', compact('patient'));
    }

    public function updatePatient(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'age' => 'required|integer',
            'file' => 'nullable|file|mimes:jpg,png,pdf|max:2048',
        ]);

        $patient = Patient::findOrFail($id);
        $patient->name = $request->name;
        $patient->age = $request->age;

        if ($request->hasFile('file')) {
            $filePath = $request->file('file')->store('patients', 'public');
            $patient->file = $filePath;
        }

        $patient->save();

        return redirect()->route('patients.index')->with('success', 'Patient updated successfully.');
    }

    public function deletePatient($id)
    {
        $patient = Patient::findOrFail($id);
        $patient->delete();

        return redirect()->route('patients.index')->with('success', 'Patient deleted successfully.');
    }
}