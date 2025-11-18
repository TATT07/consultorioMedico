<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Consultas Médicas</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen flex items-center justify-center"
      style="
        background-image: url('{{ asset('storage/login-registro/img.png') }}');
        background-repeat: no-repeat;
        background-position: center;
        background-size: cover;       /* Se ajusta sin dejar espacio en blanco */
        background-attachment: fixed; /* Mucho más elegante */
      ">

    <!-- Capa oscura MUY ligera (para resaltar formulario sin arruinar imagen) -->
    <div style="
        position: fixed;
        inset: 0;
        background: rgba(0,0,0,0.15);  /* Muy suave, casi invisible */
        z-index: -1;
    "></div>

    <!-- Contenedor del contenido -->
    <div class="flex justify-center items-center min-h-screen px-4 w-full">
        {{ $slot }}
    </div>

</body>
</html>
