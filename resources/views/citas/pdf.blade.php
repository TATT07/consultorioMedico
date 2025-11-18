<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reporte de Citas</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        h1 { text-align: center; color: #2563eb; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        .status { padding: 4px 8px; border-radius: 4px; color: white; }
        .pendiente { background-color: #f59e0b; }
        .atendida { background-color: #10b981; }
        .cancelada { background-color: #ef4444; }
    </style>
</head>
<body>
    <h1>Reporte de Citas Médicas</h1>
    <p><strong>Fecha de generación:</strong> {{ now()->format('d/m/Y H:i') }}</p>
    <p><strong>Total de citas:</strong> {{ $citas->count() }}</p>

    <table>
        <thead>
            <tr>
                <th>Paciente</th>
                <th>Doctor</th>
                <th>Fecha</th>
                <th>Hora</th>
                <th>Estado</th>
                <th>Diagnóstico</th>
                <th>Receta</th>
            </tr>
        </thead>
        <tbody>
            @foreach($citas as $cita)
                <tr>
                    <td>{{ $cita->paciente->nombre }}</td>
                    <td>{{ $cita->doctor->nombre }}</td>
                    <td>{{ \Carbon\Carbon::parse($cita->fecha)->format('d/m/Y') }}</td>
                    <td>{{ $cita->hora }}</td>
                    <td>
                        <span class="status {{ $cita->estado }}">
                            {{ ucfirst($cita->estado) }}
                        </span>
                    </td>
                    <td>{{ $cita->diagnostico ?: 'N/A' }}</td>
                    <td>{{ $cita->receta ?: 'N/A' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>