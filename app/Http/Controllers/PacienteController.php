<?php

namespace App\Http\Controllers;

use App\Models\Paciente;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class PacienteController extends Controller
{
    public function index(Request $request)
    {
        $query = Paciente::query();

        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->where('nombre', 'like', '%' . $search . '%')
                  ->orWhere('documento', 'like', '%' . $search . '%')
                  ->orWhere('email', 'like', '%' . $search . '%');
        }

        $pacientes = $query->orderBy('nombre')->get();
        return view('pacientes.index', compact('pacientes'));
    }

    public function create()
    {
        return view('pacientes.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nombre' => 'required|string|max:150',
            'documento' => 'required|string|max:50|unique:pacientes,documento|regex:/^[0-9]+$/',
            'email' => 'required|email|unique:pacientes,email',
            'telefono' => 'nullable|string|max:30|regex:/^[0-9]+$/',
            'direccion' => 'nullable|string|max:255',
            'fecha_nacimiento' => 'nullable|date',
            'historial_medico' => 'nullable|string',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('pacientes', 'public');
        }

        Paciente::create($data);

        return redirect()->route('pacientes.index')->with('success', 'Paciente creado exitosamente.');
    }

    public function show(Paciente $paciente)
    {
        return view('pacientes.show', compact('paciente'));
    }

    public function edit(Paciente $paciente)
    {
        return view('pacientes.edit', compact('paciente'));
    }

    public function update(Request $request, Paciente $paciente)
    {
        $data = $request->validate([
            'nombre' => 'required|string|max:150',
            'documento' => 'required|string|max:50|unique:pacientes,documento,' . $paciente->id,
            'email' => 'required|email|unique:pacientes,email,' . $paciente->id,
            'telefono' => 'nullable|string|max:30|regex:/^[0-9]+$/',
            'direccion' => 'nullable|string|max:255',
            'fecha_nacimiento' => 'nullable|date',
            'historial_medico' => 'nullable|string',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('pacientes', 'public');
        }

        $paciente->update($data);

        return redirect()->route('pacientes.index')->with('success', 'Paciente actualizado correctamente.');
    }

    public function destroy(Paciente $paciente)
    {
        $paciente->delete();
        return redirect()->route('pacientes.index')->with('success', 'Paciente eliminado.');
    }

    public function pdf()
    {
        $pacientes = Paciente::all();
        $pdf = Pdf::loadView('pacientes.reporte', compact('pacientes'));
        return $pdf->download('reporte_pacientes.pdf');
    }
}
