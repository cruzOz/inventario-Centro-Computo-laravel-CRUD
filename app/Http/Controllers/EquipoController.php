<?php

namespace App\Http\Controllers;

use App\Models\Equipo;
use App\Models\Ubicacion;
use Illuminate\Http\Request;

class EquipoController extends Controller
{
    public function index()
    {
        $equipos = Equipo::with('ubicacion')->get();
        return view('equipos.index', compact('equipos'));
    }

    public function create()
    {
        $ubicaciones = Ubicacion::all();
        return view('equipos.create', compact('ubicaciones'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'tipo_equipo' => 'required|string|max:255',
            'num_serie' => 'required|string|max:255|unique:equipos',
            'marca' => 'required|string|max:255',
            'modelo' => 'required|string|max:255',
            'caracteristicas' => 'required|string',
            'estado' => 'required|string|max:255',
            'ubicacion_id' => 'required|exists:ubicacions,id',
        ]);

        Equipo::create($request->all());

        return redirect()->route('equipos.index')
            ->with('success', 'Equipo registrado correctamente.');
    }

    public function show(string $id)
    {
        $equipo = Equipo::with('ubicacion')->findOrFail($id);
        return view('equipos.show', compact('equipo'));
    }

    public function edit(string $id)
    {
        $equipo = Equipo::findOrFail($id);
        $ubicaciones = Ubicacion::all();

        return view('equipos.edit', compact('equipo', 'ubicaciones'));
    }

    public function update(Request $request, string $id)
    {
        $equipo = Equipo::findOrFail($id);

        $request->validate([
            'tipo_equipo' => 'required|string|max:255',
            'num_serie' => 'required|string|max:255|unique:equipos,num_serie,' . $equipo->id,
            'marca' => 'required|string|max:255',
            'modelo' => 'required|string|max:255',
            'caracteristicas' => 'required|string',
            'estado' => 'required|string|max:255',
            'ubicacion_id' => 'required|exists:ubicacions,id',
        ]);

        $equipo->update($request->all());

        return redirect()->route('equipos.index')
            ->with('success', 'Equipo actualizado correctamente.');
    }

    public function destroy(string $id)
    {
        $equipo = Equipo::findOrFail($id);
        $equipo->delete();

        return redirect()->route('equipos.index')
            ->with('success', 'Equipo eliminado correctamente.');
    }
}
