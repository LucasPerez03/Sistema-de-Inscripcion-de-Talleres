@extends('layouts.app')

@section('titulo', 'Nuevo Taller — Centro Cultural El Faro')

@section('contenido')
    <section class="management-heading">
        <p class="eyebrow">Panel de administración</p>
        <h1>Crear un taller</h1>
        <p class="heading-subtitle">Una nueva propuesta para compartir en El Faro.</p>
    </section>

    <section class="form-panel">
        <div class="form-panel-heading">
            <span class="material-symbols-outlined" aria-hidden="true">edit_note</span>
            <div>
                <h2>Datos del taller</h2>
                <p>Completá la información de la actividad.</p>
            </div>
        </div>
        <form method="POST" action="{{ route('talleres.store') }}">
            @csrf
            @include('talleres._form')
            <div class="form-actions mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary">Guardar taller</button>
                <a href="{{ route('talleres.index') }}" class="btn btn-outline-secondary">Cancelar</a>
            </div>
        </form>
    </section>
@endsection
