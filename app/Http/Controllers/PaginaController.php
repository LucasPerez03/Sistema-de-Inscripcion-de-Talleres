<?php

namespace App\Http\Controllers;

use App\Models\Taller;
use Illuminate\Http\Request;

class PaginaController extends Controller
{
    public function inicio()
    {
        return view('paginas.inicio');
    }

    public function talleres(Request $request)
    {
        $categoria = $request->query('categoria');

        $talleres = Taller::with('docente')
            ->withCount('inscripciones')
            ->when($categoria, fn ($query) => $query->where('categoria', $categoria))
            ->orderBy('fecha_inicio')
            ->get();

        $categorias = Taller::select('categoria')->distinct()->orderBy('categoria')->pluck('categoria');

        return view('paginas.talleres', compact('talleres', 'categorias', 'categoria'));
    }

    public function detalle(Taller $taller)
    {
        $taller->load('docente')->loadCount('inscripciones');

        return view('paginas.detalle', compact('taller'));
    }

    public function contacto()
    {
        return view('paginas.contacto');
    }
}