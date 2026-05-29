@extends('layouts.app')

@section('content')

<h2>Listado de Mantenimientos</h2>

<div class="top-actions">
    <a href="{{ route('mantenimientos.create') }}" class="btn">
        Nuevo Mantenimiento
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
                <th>Equipo</th>
                <th>Tipo</th>
                <th>Fecha</th>
                <th>Acciones</th>
            </tr>
        </thead>

        <tbody>
            @foreach($mantenimientos as $mantenimiento)
                <tr>
                    <td>{{ $mantenimiento->id }}</td>
                    <td>{{ $mantenimiento->equipo->marca }} {{ $mantenimiento->equipo->modelo }}</td>
                    <td>{{ $mantenimiento->tipo_mantenimiento }}</td>
                    <td>{{ $mantenimiento->fecha_mantenimiento }}</td>

                    <td>
                        <div class="acciones">
                            <a class="btn-ver" href="{{ route('mantenimientos.show', $mantenimiento->id) }}">
                                Ver
                            </a>

                            <a class="btn-editar" href="{{ route('mantenimientos.edit', $mantenimiento->id) }}">
                                Editar
                            </a>

                            <form action="{{ route('mantenimientos.destroy', $mantenimiento->id) }}"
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
