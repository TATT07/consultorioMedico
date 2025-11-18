<?php

namespace App\Http\Controllers;

use App\Models\Cita;
use App\Models\Doctor;
use App\Models\Paciente;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class CitaController extends Controller
{
    public function index(Request $request)
    {
        $query = Cita::with(['doctor', 'paciente']);

        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->whereHas('paciente', function ($subQ) use ($search) {
                    $subQ->where('nombre', 'like', '%' . $search . '%');
                })
                ->orWhereHas('doctor', function ($subQ) use ($search) {
                    $subQ->where('nombre', 'like', '%' . $search . '%');
                })
                ->orWhere('fecha', 'like', '%' . $search . '%')
                ->orWhere('estado', 'like', '%' . $search . '%');
            });
        }

        if ($request->has('estado') && !empty($request->estado)) {
            $query->where('estado', $request->estado);
        }

        if ($request->has('doctor_id') && !empty($request->doctor_id)) {
            $query->where('doctor_id', $request->doctor_id);
        }

        $citas = $query->orderBy('fecha', 'asc')->get();
        return view('citas.index', compact('citas'));
    }

    public function create()
    {
        $doctores = Doctor::all();
        $pacientes = Paciente::all();
        return view('citas.create', compact('doctores', 'pacientes'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'paciente_id' => 'required|exists:pacientes,id',
            'doctor_id' => 'required|exists:doctores,id',
            'fecha' => 'required|date|after_or_equal:today|before:2100-01-01',
            'hora' => 'required',
            'estado' => 'required|string|max:50',
            'diagnostico' => 'nullable|string',
            'receta' => 'nullable|string',
        ]);

        Cita::create($validated);
        return redirect()->route('citas.index')->with('success', 'Cita registrada correctamente.');
    }

    public function show(Cita $cita)
    {
        $cita->load(['paciente', 'doctor']);
        return view('citas.show', compact('cita'));
    }

    public function edit(Cita $cita)
    {
        $doctores = Doctor::all();
        $pacientes = Paciente::all();
        return view('citas.edit', compact('cita', 'doctores', 'pacientes'));
    }

    public function update(Request $request, Cita $cita)
    {
        $validated = $request->validate([
            'paciente_id' => 'required|exists:pacientes,id',
            'doctor_id' => 'required|exists:doctores,id',
            'fecha' => 'required|date|after_or_equal:today|before:2100-01-01',
            'hora' => 'required',
            'estado' => 'required|string|max:50',
            'diagnostico' => 'nullable|string',
            'receta' => 'nullable|string',
        ]);

        $cita->update($validated);
        return redirect()->route('citas.index')->with('success', 'Cita actualizada correctamente.');
    }

    public function destroy(Cita $cita)
    {
        $cita->delete();
        return redirect()->route('citas.index')->with('success', 'Cita eliminada correctamente.');
    }

    public function pdf()
    {
        $citas = Cita::with(['doctor', 'paciente'])->orderBy('fecha', 'asc')->get();
        $pdf = Pdf::loadView('citas.pdf', compact('citas'));
        return $pdf->download('reporte_citas.pdf');
    }
}
