<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTallerRequest;
use App\Http\Requests\UpdateTallerRequest;
use App\Models\Docente;
use App\Models\Taller;

class TallerController extends Controller
{
    public function index()
    {
        $talleres = Taller::with('docente')
            ->withCount('inscripciones')
            ->orderBy('nombre')
            ->get();

        return view('talleres.index', compact('talleres'));
    }

    public function create()
    {
        $docentes = Docente::orderBy('nombre')->get();

        return view('talleres.create', compact('docentes'));
    }

    public function store(StoreTallerRequest $request)
    {
        Taller::create($request->validated());

        return redirect()
            ->route('talleres.index')
            ->with('exito', 'Taller creado correctamente.');
    }

    public function edit(Taller $taller)
    {
        $docentes = Docente::orderBy('nombre')->get();
        $taller->loadCount('inscripciones');

        return view('talleres.edit', compact('taller', 'docentes'));
    }

    public function update(UpdateTallerRequest $request, Taller $taller)
    {
        $taller->update($request->validated());

        return redirect()
            ->route('talleres.index')
            ->with('exito', 'Taller actualizado correctamente.');
    }

    public function destroy(Taller $taller)
    {
        if ($taller->inscripciones()->exists()) {
            return redirect()
                ->route('talleres.index')
                ->with('error', 'No se puede eliminar un taller que tiene alumnos inscriptos.');
        }

        $taller->delete();

        return redirect()
            ->route('talleres.index')
            ->with('exito', 'Taller eliminado correctamente.');
    }
}