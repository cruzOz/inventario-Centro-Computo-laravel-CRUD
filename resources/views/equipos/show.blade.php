@extends('layouts.app')

@section('content')

<h2>Detalle del Equipo</h2>

<p><strong>ID:</strong> {{ $equipo->id }}</p>
<p><strong>Tipo:</strong> {{ $equipo->tipo_equipo }}</p>
<p><strong>Número de Serie:</strong> {{ $equipo->num_serie }}</p>
<p><strong>Marca:</strong> {{ $equipo->marca }}</p>
<p><strong>Modelo:</strong> {{ $equipo->modelo }}</p>
<p><strong>Características:</strong> {{ $equipo->caracteristicas }}</p>
<p><strong>Estado:</strong> {{ $equipo->estado }}</p>
<p><strong>Ubicación:</strong> {{ $equipo->ubicacion->nombre_area ?? 'Sin ubicación' }}</p>

<a href="{{ route('equipos.index') }}">Regresar</a>

@endsection