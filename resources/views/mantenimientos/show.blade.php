@extends('layouts.app')

@section('content')

<h2>Detalle del Mantenimiento</h2>

<p>
    <strong>ID:</strong>
    {{ $mantenimiento->id }}
</p>

<p>
    <strong>Equipo:</strong>
    {{ $mantenimiento->equipo->marca }}
    {{ $mantenimiento->equipo->modelo }}
</p>

<p>
    <strong>Tipo de Mantenimiento:</strong>
    {{ $mantenimiento->tipo_mantenimiento }}
</p>

<p>
    <strong>Descripción de la Falla:</strong><br>
    {{ $mantenimiento->descripcion_falla }}
</p>

<p>
    <strong>Acciones Realizadas:</strong><br>
    {{ $mantenimiento->acciones_realizadas }}
</p>

<p>
    <strong>Fecha:</strong>
    {{ $mantenimiento->fecha_mantenimiento }}
</p>

<br>

<a href="{{ route('mantenimientos.index') }}">
    Regresar
</a>

@endsection