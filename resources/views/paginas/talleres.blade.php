@extends('layouts.app')

@section('titulo', 'Talleres — Centro Cultural El Faro')

@section('contenido')
    <section class="page-heading d-flex flex-wrap justify-content-between align-items-end gap-3">
        <div>
            <p class="eyebrow">Explorá, elegí, participá</p>
            <h1>Talleres para descubrir</h1>
            <p class="heading-subtitle">Encontrá tu próximo espacio creativo.</p>
        </div>

        <form method="GET" action="{{ route('talleres.publico') }}" class="filter-form d-flex gap-2">
            <select name="categoria" class="form-select" onchange="this.form.submit()">
                <option value="">Todas las categorías</option>
                @foreach ($categorias as $cat)
                    <option value="{{ $cat }}" {{ $categoria === $cat ? 'selected' : '' }}>
                        {{ $cat }}
                    </option>
                @endforeach
            </select>
            @if ($categoria)
                <a href="{{ route('talleres.publico') }}" class="btn btn-outline-secondary">Limpiar</a>
            @endif
        </form>
    </section>

    <section class="row g-4 workshop-grid">
        @forelse ($talleres as $taller)
            <div class="col-md-6 col-lg-4">
                <article class="workshop-card h-100">
                    <div class="workshop-card-top">
                        <span class="category-label">{{ $taller->categoria }}</span>
                        <span class="material-symbols-outlined workshop-spark" aria-hidden="true">auto_awesome</span>
                    </div>
                    <div class="card-body d-flex flex-column">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            @if ($taller->cupos_disponibles > 0)
                                <span class="seat-status seat-available"><span></span>{{ $taller->cupos_disponibles }} cupos disponibles</span>
                            @else
                                <span class="seat-status seat-full"><span></span>Completo</span>
                            @endif
                        </div>

                        <h2 class="card-title">{{ $taller->nombre }}</h2>
                        <p class="workshop-teacher">Con {{ $taller->docente->nombre }}</p>

                        <ul class="workshop-meta list-unstyled mb-4">
                            <li><span class="material-symbols-outlined" aria-hidden="true">schedule</span>{{ $taller->dia_semana }} · {{ substr($taller->hora_inicio, 0, 5) }} hs</li>
                            <li><span class="material-symbols-outlined" aria-hidden="true">payments</span>${{ number_format($taller->precio, 2, ',', '.') }}</li>
                        </ul>

                        <a href="{{ route('talleres.detalle', $taller) }}" class="workshop-link mt-auto">
                            Ver taller <span class="material-symbols-outlined" aria-hidden="true">arrow_forward</span>
                        </a>
                    </div>
                </article>
            </div>
        @empty
            <div class="col-12">
                <div class="empty-state">
                    <span class="material-symbols-outlined" aria-hidden="true">search_off</span>
                    <h2>No encontramos talleres</h2>
                    <p>Probá con otra categoría o volvé a ver todas las propuestas.</p>
                </div>
            </div>
        @endforelse
    </section>
@endsection
