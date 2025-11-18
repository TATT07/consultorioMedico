<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Reporte de Pacientes</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        table, th, td { border: 1px solid #777; }
        th {
            background: #0d6efd;
            color: white;
            padding: 8px;
        }
        td { padding: 6px; }
    </style>
</head>
<body>

<h2 style="text-align:center;">📄 Reporte de Pacientes</h2>

<table>
    <thead>
        <tr>
            <th>Nombre</th>
            <th>Documento</th>
            <th>Email</th>
            <th>Teléfono</th>
        </tr>
    </thead>

    <tbody>
        @foreach($pacientes as $p)
        <tr>
            <td>{{ $p->nombre }}</td>
            <td>{{ $p->documento }}</td>
            <td>{{ $p->email }}</td>
            <td>{{ $p->telefono }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

</body>
</html>
