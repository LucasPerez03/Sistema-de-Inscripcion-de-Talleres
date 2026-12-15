@extends('layouts.app')

@section('titulo', 'Editar Taller — Centro Cultural El Faro')

@section('contenido')
    <section class="management-heading">
        <p class="eyebrow">Panel de administración</p>
        <h1>Editar taller</h1>
        <p class="heading-subtitle">{{ $taller->nombre }} <span class="enrollment-count">{{ $taller->inscripciones_count }} inscriptos actuales</span></p>
    </section>

    <section class="form-panel">
        <div class="form-panel-heading">
            <span class="material-symbols-outlined" aria-hidden="true">edit_note</span>
            <div>
                <h2>Datos del taller</h2>
                <p>Actualizá la información de la actividad.</p>
            </div>
        </div>
        <form method="POST" action="{{ route('talleres.update', $taller) }}">
            @csrf
            @method('PUT')
            @include('talleres._form')
            <div class="form-actions mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary">Actualizar taller</button>
                <a href="{{ route('talleres.index') }}" class="btn btn-outline-secondary">Cancelar</a>
            </div>
        </form>
    </section>
@endsection
