@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto bg-white p-6 mt-10 rounded-lg shadow">

    <h2 class="text-2xl font-bold mb-4 text-yellow-600">✏️ Editar Paciente</h2>

    <form action="{{ route('pacientes.update', $paciente) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
        @csrf
        @method('PUT')

        <div>
            <label class="block font-semibold text-gray-700">Nombre *</label>
            <input type="text" name="nombre" value="{{ $paciente->nombre }}" required class="w-full border-gray-300 rounded-lg">
        </div>

        <div>
            <label class="block font-semibold text-gray-700">Documento *</label>
            <input type="text" name="documento" value="{{ $paciente->documento }}" required class="w-full border-gray-300 rounded-lg"
                   pattern="[0-9]+" title="Solo números permitidos">
        </div>

        <div>
            <label class="block font-semibold text-gray-700">Correo *</label>
            <input type="email" name="email" value="{{ $paciente->email }}" required class="w-full border-gray-300 rounded-lg">
        </div>

        <div>
            <label class="block font-semibold text-gray-700">Teléfono *</label>
            <input type="text" name="telefono" value="{{ $paciente->telefono }}" required class="w-full border-gray-300 rounded-lg"
                   pattern="[0-9]+" title="Solo números permitidos">
        </div>

        <div>
            <label class="block font-semibold text-gray-700">Historial Médico</label>
            <textarea name="historial" rows="4" class="w-full border-gray-300 rounded-lg">{{ $paciente->historial }}</textarea>
        </div>

        <div>
            <label class="block font-semibold text-gray-700">Foto</label>
            <input type="file" name="foto" accept="image/*" class="w-full border-gray-300 rounded-lg">

            @if($paciente->foto)
                <img src="{{ asset('storage/'.$paciente->foto) }}" class="w-24 h-24 rounded-full mt-2">
            @endif
        </div>

        <div class="flex justify-end gap-3">
            <a href="{{ route('pacientes.index') }}" class="px-4 py-2 bg-gray-300 rounded hover:bg-gray-400">Cancelar</a>
            <button class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">💾 Guardar cambios</button>
        </div>

    </form>

</div>
@endsection
