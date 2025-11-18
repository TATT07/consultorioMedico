@extends('layouts.app')

@section('content')
<div class="container mx-auto mt-8 px-4">
    <div class="flex justify-between items-center mb-4">
        <div class="flex items-center gap-4">
            <a href="{{ route('dashboard') }}" class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded">🏠 Dashboard</a>
            <h2 class="text-2xl font-bold text-blue-700">👨‍⚕️ Doctores Registrados</h2>
        </div>
        <div>
            <a href="{{ route('doctores.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">➕ Nuevo</a>
            <a href="{{ route('doctores.pdf') }}" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded">📄 PDF</a>
        </div>
    </div>

    <!-- Formulario de búsqueda -->
    <div class="bg-white p-4 rounded-lg shadow mb-4">
        <form method="GET" action="{{ route('doctores.index') }}" class="flex gap-4 items-end">
            <div class="flex-1">
                <label for="search" class="block text-sm font-medium text-gray-700">Buscar</label>
                <input type="text" name="search" id="search" value="{{ request('search') }}" placeholder="Nombre, especialidad o email" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
            </div>
            <div>
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">🔍 Buscar</button>
                <a href="{{ route('doctores.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded ml-2">Limpiar</a>
            </div>
        </form>
    </div>


    <div class="overflow-x-auto">
        <table class="min-w-full bg-white rounded-lg shadow overflow-hidden">
            <thead class="bg-blue-600 text-white">
                <tr>
                    <th class="py-3 px-4 text-left">Foto</th>
                    <th class="py-3 px-4 text-left">Nombre</th>
                    <th class="py-3 px-4 text-left">Especialidad</th>
                    <th class="py-3 px-4 text-left">Email</th>
                    <th class="py-3 px-4 text-left">Teléfono</th>
                    <th class="py-3 px-4 text-left">Horario</th>
                    <th class="py-3 px-4 text-left">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach($doctores as $doctor)
                    <tr class="border-b hover:bg-blue-50 transition-colors">
                        <td class="py-3 px-4 text-center">
                            @if ($doctor->foto)
                                <img src="{{ asset('storage/'.$doctor->foto) }}" alt="Foto de {{ $doctor->nombre }}" class="w-16 h-16 rounded-full mx-auto object-cover">
                            @else
                                <div class="w-16 h-16 rounded-full mx-auto bg-gray-200 flex items-center justify-center">
                                    <span class="text-gray-500 text-sm">Sin foto</span>
                                </div>
                            @endif
                        </td>
                        <td class="py-3 px-4 font-medium">{{ $doctor->nombre }}</td>
                        <td class="py-3 px-4">
                            <span class="px-2 py-1 bg-green-100 text-green-800 rounded-full text-xs font-medium">{{ $doctor->especialidad }}</span>
                        </td>
                        <td class="py-3 px-4">{{ $doctor->email }}</td>
                        <td class="py-3 px-4">{{ $doctor->telefono ?: 'N/A' }}</td>
                        <td class="py-3 px-4">{{ $doctor->horario ?: 'N/A' }}</td>
                        <td class="py-3 px-4 space-x-2">
                            <a href="{{ route('doctores.edit', $doctor) }}" class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1 rounded text-sm transition-colors">Editar</a>
                            <form action="{{ route('doctores.destroy', $doctor) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button onclick="return confirm('¿Eliminar doctor?')" class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded text-sm transition-colors">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    @if($doctores->isEmpty())
        <div class="text-center py-8 text-gray-500">
            No se encontraron doctores.
        </div>
    @endif
</div>
@endsection
