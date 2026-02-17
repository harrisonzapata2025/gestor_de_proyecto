<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel de Administración</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            display: flex;
            height: 100vh;
        }

        .sidebar {
            width: 220px;
            background-color: #1f2937;
            color: white;
            padding: 1rem;
        }

        .sidebar h2 {
            font-size: 1.5rem;
            margin-bottom: 2rem;
        }

        .sidebar a {
            display: block;
            color: white;
            text-decoration: none;
            margin-bottom: 1rem;
            padding: 0.5rem;
            border-radius: 6px;
        }

        .sidebar a:hover {
            background-color: #374151;
        }

        .content {
            flex: 1;
            padding: 2rem;
            background-color: #f3f4f6;
        }
    </style>
</head>
<body>
    <div class="sidebar">
        <h2>Admin</h2>
        <a href="{{ url('/dashboard') }}">Dashboard</a>
        <a href="{{ url('/tipos_parametros') }}">Tipos de Parámetros</a>
        <a href="#">Configuración</a>
    </div>

    <div class="content">
        @yield('content')
    </div>
</body>
</html>