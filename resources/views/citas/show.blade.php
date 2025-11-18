@extends('layouts.app')

@section('content')
<div class="container mx-auto mt-8 px-4">
    <div class="max-w-4xl mx-auto">
        <!-- Header -->
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold text-blue-700">📅 Detalles de la Cita</h2>
            <div class="space-x-2">
                <a href="{{ route('citas.edit', $cita) }}" class="bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 rounded transition-colors">
                    ✏️ Editar
                </a>
                <a href="{{ route('citas.index') }}" class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded transition-colors">
                    ← Volver
                </a>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Información Principal -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Información de la Cita -->
                <div class="bg-white shadow-lg rounded-lg p-6">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">📋 Información de la Cita</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-600">Fecha</label>
                            <p class="text-lg font-medium">{{ \Carbon\Carbon::parse($cita->fecha)->format('d/m/Y') }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-600">Hora</label>
                            <p class="text-lg font-medium">{{ $cita->hora }}</p>
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-600">Estado</label>
                            <span class="inline-flex px-3 py-1 rounded-full text-sm font-medium
                                @if($cita->estado == 'pendiente') bg-yellow-100 text-yellow-800
                                @elseif($cita->estado == 'atendida') bg-green-100 text-green-800
                                @else bg-red-100 text-red-800 @endif">
                                {{ ucfirst($cita->estado) }}
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Diagnóstico -->
                @if($cita->diagnostico)
                <div class="bg-white shadow-lg rounded-lg p-6">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">🏥 Diagnóstico</h3>
                    <p class="text-gray-700 whitespace-pre-line">{{ $cita->diagnostico }}</p>
                </div>
                @endif

                <!-- Receta -->
                @if($cita->receta)
                <div class="bg-white shadow-lg rounded-lg p-6">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">💊 Receta Médica</h3>
                    <p class="text-gray-700 whitespace-pre-line">{{ $cita->receta }}</p>
                </div>
                @endif
            </div>

            <!-- Información del Paciente y Doctor -->
            <div class="space-y-6">
                <!-- Información del Paciente -->
                <div class="bg-white shadow-lg rounded-lg p-6">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">🧑‍⚕️ Paciente</h3>
                    <div class="space-y-3">
                        @if($cita->paciente->foto)
                            <img src="{{ asset('storage/'.$cita->paciente->foto) }}" alt="Foto de {{ $cita->paciente->nombre }}"
                                 class="w-20 h-20 rounded-full mx-auto object-cover">
                        @endif
                        <div class="text-center">
                            <h4 class="font-semibold text-lg">{{ $cita->paciente->nombre }}</h4>
                            <p class="text-sm text-gray-600">Documento: {{ $cita->paciente->documento }}</p>
                            <p class="text-sm text-gray-600">{{ $cita->paciente->email }}</p>
                            @if($cita->paciente->telefono)
                                <p class="text-sm text-gray-600">Tel: {{ $cita->paciente->telefono }}</p>
                            @endif
                        </div>
                        <a href="{{ route('pacientes.show', $cita->paciente) }}"
                           class="block text-center bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded transition-colors">
                            Ver Perfil Completo
                        </a>
                    </div>
                </div>

                <!-- Información del Doctor -->
                <div class="bg-white shadow-lg rounded-lg p-6">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">👨‍⚕️ Doctor</h3>
                    <div class="space-y-3">
                        @if($cita->doctor->foto)
                            <img src="{{ asset('storage/'.$cita->doctor->foto) }}" alt="Foto de {{ $cita->doctor->nombre }}"
                                 class="w-20 h-20 rounded-full mx-auto object-cover">
                        @endif
                        <div class="text-center">
                            <h4 class="font-semibold text-lg">{{ $cita->doctor->nombre }}</h4>
                            <p class="text-sm text-blue-600 font-medium">{{ $cita->doctor->especialidad }}</p>
                            <p class="text-sm text-gray-600">{{ $cita->doctor->email }}</p>
                            @if($cita->doctor->telefono)
                                <p class="text-sm text-gray-600">Tel: {{ $cita->doctor->telefono }}</p>
                            @endif
                            @if($cita->doctor->horario)
                                <p class="text-sm text-gray-600">Horario: {{ $cita->doctor->horario }}</p>
                            @endif
                        </div>
                        <a href="{{ route('doctores.edit', $cita->doctor) }}"
                           class="block text-center bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded transition-colors">
                            Ver Perfil
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Historial Médico del Paciente -->
        @if($cita->paciente->historial_medico)
        <div class="mt-6 bg-white shadow-lg rounded-lg p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">📋 Historial Médico del Paciente</h3>
            <p class="text-gray-700 whitespace-pre-line">{{ $cita->paciente->historial_medico }}</p>
        </div>
        @endif
    </div>
</div>
@endsection