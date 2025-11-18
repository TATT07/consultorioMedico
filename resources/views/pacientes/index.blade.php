@extends('layouts.app')

@section('content')
<div class="container mx-auto mt-8 px-4">

    <div class="flex justify-between items-center mb-4">
        <div class="flex items-center gap-4">
            <a href="{{ route('dashboard') }}" class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded">🏠 Dashboard</a>
            <h2 class="text-2xl font-bold text-blue-700">🧑‍⚕️ Pacientes Registrados</h2>
        </div>

        <div>
            <a href="{{ route('pacientes.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">➕ Nuevo</a>
            <a href="{{ route('pacientes.pdf') }}" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded">📄 PDF</a>
        </div>
    </div>

    <!-- Formulario de búsqueda -->
    <div class="bg-white p-4 rounded-lg shadow mb-4">
        <form method="GET" action="{{ route('pacientes.index') }}" class="flex gap-4 items-end">
            <div class="flex-1">
                <label for="search" class="block text-sm font-medium text-gray-700">Buscar</label>
                <input type="text" name="search" id="search" value="{{ request('search') }}" placeholder="Nombre, documento o email" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
            </div>
            <div>
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">🔍 Buscar</button>
                <a href="{{ route('pacientes.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded ml-2">Limpiar</a>
            </div>
        </form>
    </div>


    <div class="overflow-x-auto">
        <table class="min-w-full bg-white rounded-lg shadow overflow-hidden">
            <thead class="bg-blue-600 text-white">
                <tr>
                    <th class="py-3 px-4 text-left">Foto</th>
                    <th class="py-3 px-4 text-left">Nombre</th>
                    <th class="py-3 px-4 text-left">Documento</th>
                    <th class="py-3 px-4 text-left">Email</th>
                    <th class="py-3 px-4 text-left">Contacto</th>
                    <th class="py-3 px-4 text-left">Acciones</th>
                </tr>
            </thead>

            <tbody>
                @foreach($pacientes as $paciente)
                    <tr class="border-b hover:bg-blue-50 transition-colors">
                        <td class="py-3 px-4 text-center">
                            @if ($paciente->foto)
                                <img src="{{ asset('storage/'.$paciente->foto) }}" alt="Foto de {{ $paciente->nombre }}" class="w-16 h-16 rounded-full mx-auto object-cover">
                            @else
                                <div class="w-16 h-16 rounded-full mx-auto bg-gray-200 flex items-center justify-center">
                                    <span class="text-gray-500 text-sm">Sin foto</span>
                                </div>
                            @endif
                        </td>

                        <td class="py-3 px-4 font-medium">{{ $paciente->nombre }}</td>
                        <td class="py-3 px-4">{{ $paciente->documento }}</td>
                        <td class="py-3 px-4">{{ $paciente->email }}</td>
                        <td class="py-3 px-4">{{ $paciente->telefono ?: 'N/A' }}</td>

                        <td class="py-3 px-4 space-x-2">
                            <a href="{{ route('pacientes.show', $paciente) }}" class="bg-green-600 hover:bg-green-700 text-white px-3 py-1 rounded text-sm transition-colors">Ver</a>
                            <a href="{{ route('pacientes.edit', $paciente) }}" class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1 rounded text-sm transition-colors">Editar</a>

                            <form action="{{ route('pacientes.destroy', $paciente) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button onclick="return confirm('¿Eliminar paciente?')" class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded text-sm transition-colors">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    @if($pacientes->isEmpty())
        <div class="text-center py-8 text-gray-500">
            No se encontraron pacientes.
        </div>
    @endif

</div>
@endsection
