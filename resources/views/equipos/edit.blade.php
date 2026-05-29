@extends('layouts.app')

@section('content')

<h2>Editar Equipo</h2>

<form action="{{ route('equipos.update', $equipo->id) }}" method="POST">

    @csrf
    @method('PUT')

    <label>Tipo de Equipo:</label><br>
    <input type="text" name="tipo_equipo"
           value="{{ $equipo->tipo_equipo }}" required>
    <br><br>

    <label>Número de Serie:</label><br>
    <input type="text" name="num_serie"
           value="{{ $equipo->num_serie }}" required>
    <br><br>

    <label>Marca:</label><br>
    <input type="text" name="marca"
           value="{{ $equipo->marca }}" required>
    <br><br>

    <label>Modelo:</label><br>
    <input type="text" name="modelo"
           value="{{ $equipo->modelo }}" required>
    <br><br>

    <label>Características:</label><br>
    <textarea name="caracteristicas" required>{{ $equipo->caracteristicas }}</textarea>
    <br><br>

    <label>Estado:</label><br>
    <select name="estado">

        <option {{ $equipo->estado == 'Disponible' ? 'selected' : '' }}>
            Disponible
        </option>

        <option {{ $equipo->estado == 'En uso' ? 'selected' : '' }}>
            En uso
        </option>

        <option {{ $equipo->estado == 'En mantenimiento' ? 'selected' : '' }}>
            En mantenimiento
        </option>

        <option {{ $equipo->estado == 'Dado de baja' ? 'selected' : '' }}>
            Dado de baja
        </option>

    </select>

    <br><br>

    <label>Ubicación:</label><br>

    <select name="ubicacion_id">

        @foreach($ubicaciones as $ubicacion)

            <option value="{{ $ubicacion->id }}"
                {{ $equipo->ubicacion_id == $ubicacion->id ? 'selected' : '' }}>

                {{ $ubicacion->nombre_area }}

            </option>

        @endforeach

    </select>

    <br><br>

    <button type="submit">
        Actualizar
    </button>

</form>

<br>

<a href="{{ route('equipos.index') }}">
    Regresar
</a>

@endsection