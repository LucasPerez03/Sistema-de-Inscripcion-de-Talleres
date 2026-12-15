@extends('layouts.app')

@section('titulo', 'Inscriptos — ' . $taller->nombre)

@section('contenido')
    <section class="management-heading">
        <div>
            <p class="eyebrow">Panel de administración · Inscriptos</p>
            <h1>{{ $taller->nombre }}</h1>
            <p class="heading-subtitle">Docente: {{ $taller->docente->nombre }} <span class="enrollment-count">{{ $taller->inscripciones_count }}/{{ $taller->cupo }} lugares ocupados</span></p>
        </div>
        <a href="{{ route('talleres.index') }}" class="btn btn-outline-secondary">Volver a gestión</a>
    </section>

    <section class="management-panel">
        <div class="panel-heading">
            <div>
                <p class="eyebrow">Lista de participantes</p>
                <h2>Inscriptos al taller</h2>
            </div>
            <span class="panel-note">Datos de inscripción</span>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle management-table enrollment-table mb-0">
                <thead>
                    <tr>
                        <th>Alumno</th>
                        <th>Email</th>
                        <th>Teléfono</th>
                        <th>Fecha de inscripción</th>
                        <th class="text-end">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($inscripciones as $inscripcion)
                        <tr>
                            <td class="workshop-name-cell">{{ $inscripcion->nombre_alumno }}</td>
                            <td>{{ $inscripcion->email }}</td>
                            <td>{{ $inscripcion->telefono ?? '-' }}</td>
                            <td>{{ $inscripcion->created_at->format('d/m/Y H:i') }}</td>
                            <td class="text-end">
                                <form method="POST" action="{{ route('inscripciones.destroy', $inscripcion) }}"
                                      onsubmit="return confirm('¿Cancelar esta inscripción?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Cancelar</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-5 text-muted">Este taller todavía no tiene alumnos inscriptos.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
