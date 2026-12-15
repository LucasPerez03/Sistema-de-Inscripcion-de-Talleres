@extends('layouts.app')

@section('titulo', $taller->nombre . ' — Centro Cultural El Faro')

@section('contenido')
    <a href="{{ route('talleres.publico') }}" class="back-link"><span aria-hidden="true">&larr;</span> Volver a los talleres</a>

    <div class="row g-4 detail-layout">
        <div class="col-lg-7">
            <article class="detail-card">
                <div class="detail-cover">
                    <span class="category-label">{{ $taller->categoria }}</span>
                    <span class="material-symbols-outlined detail-cover-icon" aria-hidden="true">flare</span>
                    <span class="detail-cover-caption">Centro Cultural El Faro</span>
                </div>
                <div class="detail-content">
                    <p class="eyebrow">Un taller para vos</p>
                    <h1>{{ $taller->nombre }}</h1>
                    <p class="detail-description">{{ $taller->descripcion ?? 'Sin descripción disponible.' }}</p>

                    <dl class="workshop-facts mb-0">
                        <div>
                            <dt><span class="material-symbols-outlined" aria-hidden="true">person</span>Docente</dt>
                            <dd>{{ $taller->docente->nombre }} <span>{{ $taller->docente->especialidad }}</span></dd>
                        </div>
                        <div>
                            <dt><span class="material-symbols-outlined" aria-hidden="true">schedule</span>Día y horario</dt>
                            <dd>{{ $taller->dia_semana }} · {{ substr($taller->hora_inicio, 0, 5) }} hs <span>{{ $taller->duracion_minutos }} minutos</span></dd>
                        </div>
                        <div>
                            <dt><span class="material-symbols-outlined" aria-hidden="true">event</span>Fecha de inicio</dt>
                            <dd>{{ $taller->fecha_inicio->format('d/m/Y') }}</dd>
                        </div>
                        <div>
                            <dt><span class="material-symbols-outlined" aria-hidden="true">payments</span>Arancel</dt>
                            <dd>${{ number_format($taller->precio, 2, ',', '.') }}</dd>
                        </div>
                        <div>
                            <dt><span class="material-symbols-outlined" aria-hidden="true">groups</span>Disponibilidad</dt>
                            <dd>
                                @if ($taller->cupos_disponibles > 0)
                                    <span class="seat-status seat-available"><span></span>{{ $taller->cupos_disponibles }} de {{ $taller->cupo }} lugares</span>
                                @else
                                    <span class="seat-status seat-full"><span></span>Sin cupos disponibles (0 de {{ $taller->cupo }})</span>
                                @endif
                            </dd>
                        </div>
                    </dl>
                </div>
            </article>
        </div>

        <div class="col-lg-5">
            <aside class="signup-card">
                <p class="eyebrow">Tu próximo paso</p>
                <h2>Sumate al taller</h2>
                <p class="signup-intro">Dejanos tus datos y reservá tu lugar.</p>

                @error('cupo')
                    <div class="alert alert-danger site-alert" role="alert">{{ $message }}</div>
                @enderror

                <form method="POST" action="{{ route('inscripciones.store', $taller) }}">
                    @csrf

                    <div class="mb-3">
                        <label for="nombre_alumno" class="form-label">Nombre y apellido *</label>
                        <input type="text" id="nombre_alumno" name="nombre_alumno"
                               value="{{ old('nombre_alumno') }}"
                               class="form-control @error('nombre_alumno') is-invalid @enderror">
                        @error('nombre_alumno')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label">Email *</label>
                        <input type="email" id="email" name="email"
                               value="{{ old('email') }}"
                               class="form-control @error('email') is-invalid @enderror">
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="telefono" class="form-label">Teléfono (opcional)</label>
                        <input type="tel" id="telefono" name="telefono" inputmode="numeric"
                               pattern="[0-9]*" maxlength="50"
                               oninput="this.value = this.value.replace(/\D/g, '')"
                               value="{{ old('telefono') }}"
                               class="form-control @error('telefono') is-invalid @enderror">
                        @error('telefono')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-primary w-100 signup-submit">
                        Enviar solicitud <span class="material-symbols-outlined" aria-hidden="true">arrow_forward</span>
                    </button>
                </form>
                <p class="signup-note">Te esperamos en El Faro.</p>
            </aside>
        </div>
    </div>
@endsection
