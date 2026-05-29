@extends('layouts.app')

@section('content')

<h2>Nuevo Mantenimiento</h2>

<form action="{{ route('mantenimientos.store') }}" method="POST">

```
@csrf

<label>Equipo:</label><br>

<select name="equipo_id">

    @foreach($equipos as $equipo)

        <option value="{{ $equipo->id }}">
            {{ $equipo->marca }} - {{ $equipo->modelo }}
        </option>

    @endforeach

</select>

<br><br>

<label>Tipo de Mantenimiento:</label><br>

<select name="tipo_mantenimiento">
    <option>Preventivo</option>
    <option>Correctivo</option>
</select>

<br><br>

<label>Descripción de la Falla:</label><br>
<textarea name="descripcion_falla"></textarea>

<br><br>

<label>Acciones Realizadas:</label><br>
<textarea name="acciones_realizadas"></textarea>

<br><br>

<label>Fecha:</label><br>
<input type="date" name="fecha_mantenimiento">

<br><br>

<button type="submit">
    Guardar
</button>
```

</form>

@endsection
