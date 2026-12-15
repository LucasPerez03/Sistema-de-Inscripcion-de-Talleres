@extends('layouts.app')

@section('titulo', 'Gestión de Talleres — Centro Cultural El Faro')

@section('contenido')
    <section class="management-heading">
        <div>
            <p class="eyebrow">Panel de administración</p>
            <h1>Gestión de talleres</h1>
            <p class="heading-subtitle">Organizá las propuestas y acompañá cada inscripción.</p>
        </div>
        <a href="{{ route('talleres.create') }}" class="btn btn-primary">
            <span class="material-symbols-outlined" aria-hidden="true">add</span> Crear taller
        </a>
    </section>

    <section class="management-panel">
        <div class="panel-heading">
            <div>
                <p class="eyebrow">Oferta cultural</p>
                <h2>Talleres cargados</h2>
            </div>
            <span class="panel-note">Centro Cultural El Faro</span>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle management-table mb-0">
                <thead>
                    <tr>
                        <th>Taller</th>
                        <th>Categoría</th>
                        <th>Docente</th>
                        <th>Horario</th>
                        <th>Inscriptos</th>
                        <th class="text-end">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($talleres as $taller)
                        <tr>
                            <td class="workshop-name-cell">{{ $taller->nombre }}</td>
                            <td><span class="category-label">{{ $taller->categoria }}</span></td>
                            <td>{{ $taller->docente->nombre }}</td>
                            <td>{{ $taller->dia_semana }} {{ substr($taller->hora_inicio, 0, 5) }}</td>
                            <td>
                                <span class="seat-status {{ $taller->inscripciones_count >= $taller->cupo ? 'seat-full' : 'seat-available' }}">
                                    <span></span>{{ $taller->inscripciones_count }}/{{ $taller->cupo }}
                                </span>
                            </td>
                            <td class="text-end text-nowrap">
                                <div class="table-actions">
                                    <a href="{{ route('inscripciones.index', $taller) }}" class="btn btn-sm btn-outline-info">Inscriptos</a>
                                    <a href="{{ route('talleres.edit', $taller) }}" class="btn btn-sm btn-outline-warning">Editar</a>
                                    <form method="POST" action="{{ route('talleres.destroy', $taller) }}" class="d-inline"
                                          onsubmit="return confirm('¿Seguro que querés eliminar este taller?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">Eliminar</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">Todavía no hay talleres cargados.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
