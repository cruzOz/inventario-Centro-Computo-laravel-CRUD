@extends('layouts.app')

@section('content')

<h2>Listado de Ubicaciones</h2>

<div class="top-actions">
    <a href="{{ route('ubicaciones.create') }}" class="btn">
        Nueva Ubicación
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
                <th>Nombre del Área</th>
                <th>Capacidad</th>
                <th>Acciones</th>
            </tr>
        </thead>

        <tbody>
            @foreach($ubicaciones as $ubicacion)
                <tr>
                    <td>{{ $ubicacion->id }}</td>
                    <td>{{ $ubicacion->nombre_area }}</td>
                    <td>{{ $ubicacion->capacidad }}</td>

                    <td>
                        <div class="acciones">
                            <a class="btn-ver" href="{{ route('ubicaciones.show', $ubicacion->id) }}">
                                Ver
                            </a>

                            <a class="btn-editar" href="{{ route('ubicaciones.edit', $ubicacion->id) }}">
                                Editar
                            </a>

                            <form action="{{ route('ubicaciones.destroy', $ubicacion->id) }}"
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