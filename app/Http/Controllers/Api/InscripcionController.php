<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreInscripcionRequest;
use App\Models\Taller;
use Illuminate\Http\JsonResponse;

class InscripcionController extends Controller
{
    public function store(StoreInscripcionRequest $request, Taller $taller): JsonResponse
    {
        $inscripcion = $taller->inscripciones()->create($request->validated());

        return response()->json($inscripcion, 201);
    }
}