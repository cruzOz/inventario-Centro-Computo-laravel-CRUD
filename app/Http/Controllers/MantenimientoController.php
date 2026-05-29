<?php

namespace App\Http\Controllers;

use App\Models\Mantenimiento;
use App\Models\Equipo;
use Illuminate\Http\Request;

class MantenimientoController extends Controller
{
    public function index()
    {
        $mantenimientos = Mantenimiento::with('equipo')->get();
        return view('mantenimientos.index', compact('mantenimientos'));
    }

    public function create()
    {
        $equipos = Equipo::all();
        return view('mantenimientos.create', compact('equipos'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'equipo_id' => 'required|exists:equipos,id',
            'tipo_mantenimiento' => 'required|string|max:255',
            'descripcion_falla' => 'required|string',
            'acciones_realizadas' => 'required|string',
            'fecha_mantenimiento' => 'required|date',
        ]);

        Mantenimiento::create($request->all());

        return redirect()->route('mantenimientos.index')
            ->with('success', 'Mantenimiento registrado correctamente.');
    }

    public function show(string $id)
    {
        $mantenimiento = Mantenimiento::with('equipo')->findOrFail($id);
        return view('mantenimientos.show', compact('mantenimiento'));
    }

    public function edit(string $id)
    {
        $mantenimiento = Mantenimiento::findOrFail($id);
        $equipos = Equipo::all();

        return view('mantenimientos.edit', compact('mantenimiento', 'equipos'));
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'equipo_id' => 'required|exists:equipos,id',
            'tipo_mantenimiento' => 'required|string|max:255',
            'descripcion_falla' => 'required|string',
            'acciones_realizadas' => 'required|string',
            'fecha_mantenimiento' => 'required|date',
        ]);

        $mantenimiento = Mantenimiento::findOrFail($id);
        $mantenimiento->update($request->all());

        return redirect()->route('mantenimientos.index')
            ->with('success', 'Mantenimiento actualizado correctamente.');
    }

    public function destroy(string $id)
    {
        $mantenimiento = Mantenimiento::findOrFail($id);
        $mantenimiento->delete();

        return redirect()->route('mantenimientos.index')
            ->with('success', 'Mantenimiento eliminado correctamente.');
    }
}