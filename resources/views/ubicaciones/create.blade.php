@extends('layouts.app')

@section('content')

<h2>Nueva Ubicación</h2>

<form action="{{ route('ubicaciones.store') }}" method="POST">

```
@csrf

<label>Nombre del Área:</label>
<br>
<input type="text" name="nombre_area" required>
<br><br>

<label>Capacidad:</label>
<br>
<input type="number" name="capacidad" required>
<br><br>

<button type="submit">
    Guardar
</button>
```

</form>

<br>

<a href="{{ route('ubicaciones.index') }}">
    Regresar
</a>

@endsection
