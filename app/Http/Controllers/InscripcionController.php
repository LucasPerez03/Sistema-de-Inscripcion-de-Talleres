<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreInscripcionRequest;
use App\Models\Inscripcion;
use App\Models\Taller;

class InscripcionController extends Controller
{
    public function index(Taller $taller)
    {
        $taller->load('docente')->loadCount('inscripciones');
        $inscripciones = $taller->inscripciones()
            ->orderBy('created_at')
            ->get();

        return view('inscripciones.index', compact('taller', 'inscripciones'));
    }

    public function store(StoreInscripcionRequest $request, Taller $taller)
    {
        $taller->inscripciones()->create($request->validated());

        return redirect()
            ->route('talleres.detalle', $taller)
            ->with('exito', '¡Inscripción realizada con éxito!');
    }

    public function destroy(Inscripcion $inscripcion)
    {
        $taller = $inscripcion->taller;
        $inscripcion->delete();

        return redirect()
            ->route('inscripciones.index', $taller)
            ->with('exito', 'Inscripción cancelada correctamente.');
    }
}