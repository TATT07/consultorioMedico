<?php

namespace App\Http\Controllers;

use App\Models\Doctor;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class DoctorController extends Controller
{
    public function index(Request $request)
    {
        $query = Doctor::query();

        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->where('nombre', 'like', '%' . $search . '%')
                  ->orWhere('especialidad', 'like', '%' . $search . '%')
                  ->orWhere('email', 'like', '%' . $search . '%');
        }

        $doctores = $query->get();
        return view('doctores.index', compact('doctores'));
    }

    public function create()
    {
        return view('doctores.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:150',
            'especialidad' => 'required|string|max:100',
            'email' => 'required|email|unique:doctores,email',
            'telefono' => 'nullable|string|max:20|regex:/^[0-9]+$/',
            'horario' => 'nullable|string|max:100',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = $request->all();
        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('doctores', 'public');
        }

        Doctor::create($data);

        return redirect()->route('doctores.index')->with('success', '✅ Doctor creado exitosamente.');
    }

                public function edit(Doctor $doctor)
            {
                return view('doctores.edit', compact('doctor'));
            }

            public function update(Request $request, Doctor $doctor)
            {
                $request->validate([
                    'nombre' => 'required|string|max:150',
                    'especialidad' => 'required|string|max:100',
                    'email' => 'required|email|unique:doctores,email,' . $doctor->id,
                    'telefono' => 'nullable|string|max:20|regex:/^[0-9]+$/',
                    'horario' => 'nullable|string|max:100',
                    'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
                ]);

                $data = $request->all();
                if ($request->hasFile('foto')) {
                    $data['foto'] = $request->file('foto')->store('doctores', 'public');
                }

                $doctor->update($data);

                return redirect()->route('doctores.index')->with('success', '✅ Doctor actualizado correctamente.');
            }


    public function destroy(Doctor $doctor)
    {
        $doctor->delete();
        return redirect()->route('doctores.index')->with('success', '🗑️ Doctor eliminado correctamente.');
    }

    public function reportePDF()
    {
        $doctores = Doctor::all();
        $pdf = Pdf::loadView('doctores.reporte', compact('doctores'));
        return $pdf->download('reporte_doctores.pdf');
    }
}
