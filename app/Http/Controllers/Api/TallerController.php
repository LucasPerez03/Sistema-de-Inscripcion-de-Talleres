<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTallerRequest;
use App\Http\Requests\UpdateTallerRequest;
use App\Models\Taller;
use Illuminate\Http\JsonResponse;

class TallerController extends Controller
{
    public function index(): JsonResponse
    {
        $talleres = Taller::with('docente')
            ->withCount('inscripciones')
            ->orderBy('nombre')
            ->get()
            ->each->append('cupos_disponibles');

        return response()->json($talleres, 200);
    }

    public function show(Taller $taller): JsonResponse
    {
        $taller->load('docente')
            ->loadCount('inscripciones')
            ->append('cupos_disponibles');

        return response()->json($taller, 200);
    }

    public function store(StoreTallerRequest $request): JsonResponse
    {
        $taller = Taller::create($request->validated());
        $taller->load('docente')
            ->loadCount('inscripciones')
            ->append('cupos_disponibles');

        return response()->json($taller, 201);
    }

    public function update(UpdateTallerRequest $request, Taller $taller): JsonResponse
    {
        $taller->update($request->validated());
        $taller->load('docente')
            ->loadCount('inscripciones')
            ->append('cupos_disponibles');

        return response()->json($taller, 200);
    }

    public function destroy(Taller $taller): JsonResponse
    {
        if ($taller->inscripciones()->exists()) {
            return response()->json([
                'message' => 'No se puede eliminar un taller que tiene alumnos inscriptos.',
            ], 409);
        }

        $taller->delete();

        return response()->json(null, 204);
    }
}