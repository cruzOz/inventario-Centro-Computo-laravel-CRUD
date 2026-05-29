@extends('layouts.app')

@section('content')

<h2>Editar Mantenimiento</h2>

<form action="{{ route('mantenimientos.update', $mantenimiento->id) }}" method="POST">

    @csrf
    @method('PUT')

    <label>Equipo:</label><br>

    <select name="equipo_id">

        @foreach($equipos as $equipo)

            <option value="{{ $equipo->id }}"
                {{ $mantenimiento->equipo_id == $equipo->id ? 'selected' : '' }}>

                {{ $equipo->marca }} - {{ $equipo->modelo }}

            </option>

        @endforeach

    </select>

    <br><br>

    <label>Tipo de Mantenimiento:</label><br>

    <select name="tipo_mantenimiento">

        <option value="Preventivo"
            {{ $mantenimiento->tipo_mantenimiento == 'Preventivo' ? 'selected' : '' }}>
            Preventivo
        </option>

        <option value="Correctivo"
            {{ $mantenimiento->tipo_mantenimiento == 'Correctivo' ? 'selected' : '' }}>
            Correctivo
        </option>

    </select>

    <br><br>

    <label>Descripción de la Falla:</label><br>

    <textarea name="descripcion_falla" rows="4" cols="50">{{ $mantenimiento->descripcion_falla }}</textarea>

    <br><br>

    <label>Acciones Realizadas:</label><br>

    <textarea name="acciones_realizadas" rows="4" cols="50">{{ $mantenimiento->acciones_realizadas }}</textarea>

    <br><br>

    <label>Fecha:</label><br>

    <input type="date"
           name="fecha_mantenimiento"
           value="{{ $mantenimiento->fecha_mantenimiento }}">

    <br><br>

    <button type="submit">
        Actualizar
    </button>

</form>

<br>

<a href="{{ route('mantenimientos.index') }}">
    Regresar
</a>

@endsection