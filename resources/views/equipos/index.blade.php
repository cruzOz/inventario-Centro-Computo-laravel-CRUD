@extends('layouts.app')

@section('content')

<h2>Listado de Equipos</h2>

<div class="top-actions">
    <a href="{{ route('equipos.create') }}" class="btn">
        Nuevo Equipo
    </a>
</div>

@if(session('success'))
    <p class="success">
        {{ session('success') }}
    </p>
@endif

<div class="table-responsive">
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Tipo</th>
                <th>Número Serie</th>
                <th>Marca</th>
                <th>Modelo</th>
                <th>Estado</th>
                <th>Ubicación</th>
                <th>Acciones</th>
            </tr>
        </thead>

        <tbody>
            @foreach($equipos as $equipo)
                <tr>
                    <td>{{ $equipo->id }}</td>
                    <td>{{ $equipo->tipo_equipo }}</td>
                    <td>{{ $equipo->num_serie }}</td>
                    <td>{{ $equipo->marca }}</td>
                    <td>{{ $equipo->modelo }}</td>
                    <td>{{ $equipo->estado }}</td>
                    <td>{{ $equipo->ubicacion->nombre_area ?? 'Sin ubicación' }}</td>

                    <td>
                        <div class="acciones">
                            <a class="btn-ver" href="{{ route('equipos.show', $equipo->id) }}">
                                Ver
                            </a>

                            <a class="btn-editar" href="{{ route('equipos.edit', $equipo->id) }}">
                                Editar
                            </a>

                            <form action="{{ route('equipos.destroy', $equipo->id) }}"
                                  method="POST"
                                  style="display:inline;">
                                @csrf
                                @method('DELETE')

                                <button class="btn-eliminar" type="submit">
                                    Eliminar
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

@endsection