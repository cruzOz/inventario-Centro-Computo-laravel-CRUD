<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Inventario Centro de Cómputo</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: 'Segoe UI', Arial, sans-serif;
            background: linear-gradient(135deg, #0f172a, #1e3a8a, #eef2ff);
            min-height: 100vh;
            color: #111827;
        }

        .header {
            background: rgba(15, 23, 42, 0.96);
            color: white;
            padding: 32px 40px;
            text-align: center;
        }

        .header h1 {
            margin: 0;
            font-size: 40px;
            letter-spacing: 1px;
        }

        .header p {
            margin-top: 8px;
            color: #cbd5e1;
            font-size: 16px;
        }

        .menu {
            background: rgba(30, 41, 59, 0.97);
            padding: 16px;
            display: flex;
            justify-content: center;
            gap: 18px;
            flex-wrap: wrap;
        }

        .menu a {
            color: white;
            text-decoration: none;
            background: #2563eb;
            padding: 12px 22px;
            border-radius: 14px;
            font-weight: bold;
            transition: 0.3s;
        }

        .menu a:hover {
            background: #60a5fa;
            transform: translateY(-4px);
        }

        .container {
            width: 92%;
            margin: 35px auto;
            background: rgba(255,255,255,0.96);
            padding: 35px;
            border-radius: 22px;
            box-shadow: 0 18px 35px rgba(0,0,0,0.25);
            animation: aparecer 0.5s ease;
        }

        @keyframes aparecer {
            from {
                opacity: 0;
                transform: translateY(25px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        h2 {
            text-align: center;
            font-size: 30px;
            color: #0f172a;
            margin-top: 0;
        }

        .top-actions {
            text-align: center;
            margin: 25px 0;
        }

        .btn {
            display: inline-block;
            background: #2563eb;
            color: white;
            padding: 12px 20px;
            border-radius: 12px;
            text-decoration: none;
            border: none;
            cursor: pointer;
            transition: 0.3s;
            font-weight: bold;
            font-size: 15px;
        }

        .btn:hover {
            background: #1d4ed8;
            transform: scale(1.06);
        }

        .table-responsive {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            overflow: hidden;
            border-radius: 14px;
        }

        th {
            background: #0f172a;
            color: white;
            text-align: center;
        }

        th, td {
            padding: 15px;
            border-bottom: 1px solid #e5e7eb;
            text-align: center;
        }

        tr:hover {
            background: #dbeafe;
            transition: 0.3s;
        }

        input, select, textarea {
            width: 100%;
            padding: 12px;
            margin-top: 6px;
            margin-bottom: 15px;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            outline: none;
            font-size: 15px;
        }

        input:focus, select:focus, textarea:focus {
            border-color: #2563eb;
            box-shadow: 0 0 8px rgba(37,99,235,0.4);
        }

        label {
            font-weight: bold;
        }

        .form-card {
            max-width: 700px;
            margin: auto;
            background: #f8fafc;
            padding: 25px;
            border-radius: 16px;
        }

        .success {
            background: #dcfce7;
            color: #166534;
            padding: 12px;
            border-radius: 12px;
            font-weight: bold;
            text-align: center;
        }

        .acciones {
            display: flex;
            justify-content: center;
            gap: 8px;
            align-items: center;
            flex-wrap: wrap;
        }

        .btn-ver,
        .btn-editar,
        .btn-eliminar {
            color: white;
            padding: 9px 13px;
            border-radius: 10px;
            text-decoration: none;
            border: none;
            cursor: pointer;
            font-weight: bold;
            transition: 0.3s;
            font-size: 14px;
        }

        .btn-ver {
            background: #0ea5e9;
        }

        .btn-editar {
            background: #f59e0b;
        }

        .btn-eliminar {
            background: #dc2626;
        }

        .btn-ver:hover,
        .btn-editar:hover,
        .btn-eliminar:hover {
            transform: scale(1.08);
            opacity: 0.9;
        }

        .link-regresar {
            display: inline-block;
            margin-top: 20px;
            color: #2563eb;
            font-weight: bold;
            text-decoration: none;
        }

        .detalle {
            max-width: 700px;
            margin: auto;
            background: #f8fafc;
            padding: 25px;
            border-radius: 16px;
        }

        .detalle p {
            font-size: 17px;
        }
    </style>
</head>
<body>

    <div class="header">
        <h1>Inventario Centro de Cómputo</h1>
        <p>Sistema CRUD para el control de equipos, ubicaciones y mantenimientos</p>
    </div>

    <div class="menu">
        <a href="{{ route('ubicaciones.index') }}">📍 Ubicaciones</a>
        <a href="{{ route('equipos.index') }}">💻 Equipos</a>
        <a href="{{ route('mantenimientos.index') }}">🛠️ Mantenimientos</a>
    </div>

    <div class="container">
        @yield('content')
    </div>

</body>
</html>