@extends('layouts.app')

@section('content')

<h2>Editar Ubicación</h2>

<form action="{{ route('ubicaciones.update', $ubicacion->id) }}" method="POST">

```
@csrf
@method('PUT')

<label>Nombre del Área:</label>
<br>
<input type="text"
       name="nombre_area"
       value="{{ $ubicacion->nombre_area }}"
       required>
<br><br>

<label>Capacidad:</label>
<br>
<input type="number"
       name="capacidad"
       value="{{ $ubicacion->capacidad }}"
       required>
<br><br>

<button type="submit">
    Actualizar
</button>
```

</form>

<br>

<a href="{{ route('ubicaciones.index') }}">
    Regresar
</a>

@endsection
