@extends('layouts.app')

@section('content')

<h2>Detalle de Ubicación</h2>

<p>
    <strong>ID:</strong>
    {{ $ubicacion->id }}
</p>

<p>
    <strong>Área:</strong>
    {{ $ubicacion->nombre_area }}
</p>

<p>
    <strong>Capacidad:</strong>
    {{ $ubicacion->capacidad }}
</p>

<a href="{{ route('ubicaciones.index') }}">
    Regresar
</a>

@endsection
