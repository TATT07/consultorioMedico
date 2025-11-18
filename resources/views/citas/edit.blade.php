@extends('layouts.app')

@section('content')
<div class="container mx-auto mt-8 px-4">
    <div class="max-w-2xl mx-auto bg-white shadow-lg rounded-lg p-6">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold text-blue-700">📅 Editar Cita Médica</h2>
            <a href="{{ route('citas.index') }}" class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded">← Volver</a>
        </div>

        <form action="{{ route('citas.update', $cita) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Paciente -->
                <div>
                    <label for="paciente_id" class="block text-sm font-medium text-gray-700 mb-2">Paciente *</label>
                    <select name="paciente_id" id="paciente_id" required
                            class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 @error('paciente_id') border-red-500 @enderror">
                        <option value="">Seleccione un paciente</option>
                        @foreach($pacientes as $paciente)
                            <option value="{{ $paciente->id }}" {{ old('paciente_id', $cita->paciente_id) == $paciente->id ? 'selected' : '' }}>
                                {{ $paciente->nombre }} - {{ $paciente->documento }}
                            </option>
                        @endforeach
                    </select>
                    @error('paciente_id')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Doctor -->
                <div>
                    <label for="doctor_id" class="block text-sm font-medium text-gray-700 mb-2">Doctor *</label>
                    <select name="doctor_id" id="doctor_id" required
                            class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 @error('doctor_id') border-red-500 @enderror">
                        <option value="">Seleccione un doctor</option>
                        @foreach($doctores as $doctor)
                            <option value="{{ $doctor->id }}" {{ old('doctor_id', $cita->doctor_id) == $doctor->id ? 'selected' : '' }}>
                                {{ $doctor->nombre }} - {{ $doctor->especialidad }}
                            </option>
                        @endforeach
                    </select>
                    @error('doctor_id')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Fecha -->
                <div>
                    <label for="fecha" class="block text-sm font-medium text-gray-700 mb-2">Fecha *</label>
                    <input type="date" name="fecha" id="fecha" required
                           value="{{ old('fecha', $cita->fecha) }}"
                           min="{{ date('Y-m-d') }}"
                           max="2099-12-31"
                           class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 @error('fecha') border-red-500 @enderror">
                    @error('fecha')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Hora -->
                <div>
                    <label for="hora" class="block text-sm font-medium text-gray-700 mb-2">Hora *</label>
                    <input type="time" name="hora" id="hora" required
                           value="{{ old('hora', $cita->hora) }}"
                           class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 @error('hora') border-red-500 @enderror">
                    @error('hora')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Estado -->
                <div>
                    <label for="estado" class="block text-sm font-medium text-gray-700 mb-2">Estado *</label>
                    <select name="estado" id="estado" required
                            class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 @error('estado') border-red-500 @enderror">
                        <option value="pendiente" {{ old('estado', $cita->estado) == 'pendiente' ? 'selected' : '' }}>Pendiente</option>
                        <option value="atendida" {{ old('estado', $cita->estado) == 'atendida' ? 'selected' : '' }}>Atendida</option>
                        <option value="cancelada" {{ old('estado', $cita->estado) == 'cancelada' ? 'selected' : '' }}>Cancelada</option>
                    </select>
                    @error('estado')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Diagnóstico -->
            <div>
                <label for="diagnostico" class="block text-sm font-medium text-gray-700 mb-2">Diagnóstico</label>
                <textarea name="diagnostico" id="diagnostico" rows="3"
                          class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 @error('diagnostico') border-red-500 @enderror"
                          placeholder="Ingrese el diagnóstico de la cita">{{ old('diagnostico', $cita->diagnostico) }}</textarea>
                @error('diagnostico')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Receta -->
            <div>
                <label for="receta" class="block text-sm font-medium text-gray-700 mb-2">Receta Médica</label>
                <textarea name="receta" id="receta" rows="4"
                          class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 @error('receta') border-red-500 @enderror"
                          placeholder="Ingrese la receta médica">{{ old('receta', $cita->receta) }}</textarea>
                @error('receta')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Botones -->
            <div class="flex justify-end space-x-4 pt-4">
                <a href="{{ route('citas.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-2 rounded-md transition-colors">
                    Cancelar
                </a>
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-md transition-colors">
                    💾 Actualizar Cita
                </button>
            </div>
        </form>
    </div>
</div>
@endsection