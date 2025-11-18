@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto bg-white p-6 mt-10 rounded-lg shadow">

    <h2 class="text-2xl font-bold mb-4 text-blue-700">👁️ Detalles del Paciente</h2>

    <div class="flex items-center gap-6">
        @if($paciente->foto)
            <img src="{{ asset('storage/'.$paciente->foto) }}" class="w-28 h-28 rounded-full shadow">
        @else
            <div class="w-28 h-28 bg-gray-200 rounded-full flex items-center justify-center">Sin foto</div>
        @endif

        <div>
            <p><strong>Nombre:</strong> {{ $paciente->nombre }}</p>
            <p><strong>Documento:</strong> {{ $paciente->documento }}</p>
            <p><strong>Correo:</strong> {{ $paciente->email }}</p>
            <p><strong>Teléfono:</strong> {{ $paciente->telefono }}</p>
        </div>
    </div>

    <div class="mt-6">
        <h3 class="font-bold mb-2">🩺 Historial Médico</h3>
        <p class="bg-gray-100 p-4 rounded-lg border">{{ $paciente->historial ?: 'Sin historial disponible.' }}</p>
    </div>

    <div class="mt-6 text-right">
        <a href="{{ route('pacientes.index') }}" class="px-4 py-2 bg-gray-400 text-white rounded hover:bg-gray-500">⬅ Volver</a>
    </div>

</div>
@endsection
