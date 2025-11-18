@extends('layouts.app')

@section('content')
<div class="max-w-xl mx-auto bg-white shadow p-6 rounded">

    <h2 class="text-2xl font-bold text-blue-700 mb-4">🧑‍⚕️ Registrar Paciente</h2>

    <form action="{{ route('pacientes.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="mb-3">
            <label>Nombre</label>
            <input type="text" name="nombre" class="w-full border rounded p-2" required>
        </div>

        <div class="mb-3">
            <label>Documento *</label>
            <input type="text" name="documento" class="w-full border rounded p-2" required
                   pattern="[0-9]+" title="Solo números permitidos">
        </div>

        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="w-full border rounded p-2" required>
        </div>

        <div class="mb-3">
            <label>Teléfono</label>
            <input type="text" name="telefono" class="w-full border rounded p-2"
                   pattern="[0-9]+" title="Solo números permitidos">
        </div>

        <div class="mb-3">
            <label>Dirección</label>
            <input type="text" name="direccion" class="w-full border rounded p-2">
        </div>

        <div class="mb-3">
            <label>Fecha de nacimiento</label>
            <input type="date" name="fecha_nacimiento" class="w-full border rounded p-2">
        </div>

        <div class="mb-3">
            <label>Historial médico</label>
            <textarea name="historial_medico" class="w-full border rounded p-2"></textarea>
        </div>

        <div class="mb-3">
            <label>Foto</label>
            <input type="file" name="foto" class="w-full border rounded p-2">
        </div>

        <button class="bg-blue-600 text-white px-4 py-2 rounded w-full">
            Guardar Paciente
        </button>

    </form>

</div>
@endsection
