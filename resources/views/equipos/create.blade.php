@extends('layouts.app')

@section('content')

<h2>Nuevo Equipo</h2>

<form action="{{ route('equipos.store') }}" method="POST">

```
@csrf

<label>Tipo de Equipo:</label><br>
<input type="text" name="tipo_equipo" required>
<br><br>

<label>Número de Serie:</label><br>
<input type="text" name="num_serie" required>
<br><br>

<label>Marca:</label><br>
<input type="text" name="marca" required>
<br><br>

<label>Modelo:</label><br>
<input type="text" name="modelo" required>
<br><br>

<label>Características:</label><br>
<textarea name="caracteristicas" required></textarea>
<br><br>

<label>Estado:</label><br>
<select name="estado">
    <option>Disponible</option>
    <option>En uso</option>
    <option>En mantenimiento</option>
    <option>Dado de baja</option>
</select>
<br><br>

<label>Ubicación:</label><br>
<select name="ubicacion_id">

    @foreach($ubicaciones as $ubicacion)

        <option value="{{ $ubicacion->id }}">
            {{ $ubicacion->nombre_area }}
        </option>

    @endforeach

</select>

<br><br>

<button type="submit">
    Guardar
</button>
```

</form>

<br>

<a href="{{ route('equipos.index') }}">
    Regresar
</a>

@endsection
