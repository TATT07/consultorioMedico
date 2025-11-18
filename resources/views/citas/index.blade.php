@extends('layouts.app')

@section('content')
<div class="container mx-auto mt-8 px-4">
    <div class="flex justify-between items-center mb-4">
        <div class="flex items-center gap-4">
            <a href="{{ route('dashboard') }}" class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded">🏠 Dashboard</a>
            <h2 class="text-2xl font-bold text-blue-700">📅 Citas Registradas</h2>
        </div>
        <div>
            <a href="{{ route('citas.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">➕ Nueva Cita</a>
            <a href="{{ route('citas.pdf') }}" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded">📄 PDF</a>
        </div>
    </div>

    <!-- Formulario de búsqueda y filtros -->
    <div class="bg-white p-4 rounded-lg shadow mb-4">
        <form method="GET" action="{{ route('citas.index') }}" class="flex flex-wrap gap-4 items-end">
            <div class="flex-1 min-w-64">
                <label for="search" class="block text-sm font-medium text-gray-700">Buscar</label>
                <input type="text" name="search" id="search" value="{{ request('search') }}" placeholder="Nombre paciente, doctor, fecha o estado" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
            </div>
            <div>
                <label for="doctor_id" class="block text-sm font-medium text-gray-700">Doctor</label>
                <select name="doctor_id" id="doctor_id" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                    <option value="">Todos los doctores</option>
                    @foreach(\App\Models\Doctor::all() as $doctor)
                        <option value="{{ $doctor->id }}" {{ request('doctor_id') == $doctor->id ? 'selected' : '' }}>{{ $doctor->nombre }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="estado" class="block text-sm font-medium text-gray-700">Estado</label>
                <select name="estado" id="estado" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                    <option value="">Todos</option>
                    <option value="pendiente" {{ request('estado') == 'pendiente' ? 'selected' : '' }}>Pendiente</option>
                    <option value="atendida" {{ request('estado') == 'atendida' ? 'selected' : '' }}>Atendida</option>
                    <option value="cancelada" {{ request('estado') == 'cancelada' ? 'selected' : '' }}>Cancelada</option>
                </select>
            </div>
            <div>
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">🔍 Buscar</button>
                <a href="{{ route('citas.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded ml-2">Limpiar</a>
            </div>
        </form>
    </div>

    <div class="overflow-x-auto">
        <table class="min-w-full bg-white rounded-lg shadow overflow-hidden">
            <thead class="bg-blue-600 text-white">
                <tr>
                    <th class="py-3 px-4 text-left">Paciente</th>
                    <th class="py-3 px-4 text-left">Doctor</th>
                    <th class="py-3 px-4 text-left">Fecha</th>
                    <th class="py-3 px-4 text-left">Hora</th>
                    <th class="py-3 px-4 text-left">Estado</th>
                    <th class="py-3 px-4 text-left">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach($citas as $cita)
                    <tr class="border-b hover:bg-blue-50 transition-colors">
                        <td class="py-3 px-4">{{ $cita->paciente->nombre }}</td>
                        <td class="py-3 px-4">{{ $cita->doctor->nombre }}</td>
                        <td class="py-3 px-4">{{ \Carbon\Carbon::parse($cita->fecha)->format('d/m/Y') }}</td>
                        <td class="py-3 px-4">{{ $cita->hora }}</td>
                        <td class="py-3 px-4">
                            <span class="px-2 py-1 rounded-full text-xs font-medium
                                @if($cita->estado == 'pendiente') bg-yellow-100 text-yellow-800
                                @elseif($cita->estado == 'atendida') bg-green-100 text-green-800
                                @else bg-red-100 text-red-800 @endif">
                                {{ ucfirst($cita->estado) }}
                            </span>
                        </td>
                        <td class="py-3 px-4 space-x-2">
                            <a href="{{ route('citas.show', $cita) }}" class="bg-green-600 hover:bg-green-700 text-white px-3 py-1 rounded text-sm transition-colors">Ver</a>
                            <a href="{{ route('citas.edit', $cita) }}" class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1 rounded text-sm transition-colors">Editar</a>
                            <form action="{{ route('citas.destroy', $cita) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button onclick="return confirm('¿Eliminar cita?')" class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded text-sm transition-colors">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    @if($citas->isEmpty())
        <div class="text-center py-8 text-gray-500">
            No se encontraron citas.
        </div>
    @endif
</div>
@endsection