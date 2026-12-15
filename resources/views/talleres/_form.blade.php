<div class="row g-4 workshop-form">
    <div class="col-md-6">
        <label for="nombre" class="form-label">Nombre del taller *</label>
        <input type="text" id="nombre" name="nombre"
               value="{{ old('nombre', $taller->nombre ?? '') }}"
               class="form-control @error('nombre') is-invalid @enderror">
        @error('nombre') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label for="categoria" class="form-label">Categoría *</label>
        <input type="text" id="categoria" name="categoria"
               value="{{ old('categoria', $taller->categoria ?? '') }}"
               placeholder="Ej: Artes plásticas, Música, Fotografía..."
               class="form-control @error('categoria') is-invalid @enderror">
        @error('categoria') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label for="docente_id" class="form-label">Docente *</label>
        <select id="docente_id" name="docente_id" class="form-select @error('docente_id') is-invalid @enderror">
            <option value="">Seleccionar docente...</option>
            @foreach ($docentes as $docente)
                <option value="{{ $docente->id }}"
                    {{ old('docente_id', $taller->docente_id ?? '') == $docente->id ? 'selected' : '' }}>
                    {{ $docente->nombre }} ({{ $docente->especialidad }})
                </option>
            @endforeach
        </select>
        @error('docente_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label for="dia_semana" class="form-label">Día de la semana *</label>
        <select id="dia_semana" name="dia_semana" class="form-select @error('dia_semana') is-invalid @enderror">
            @foreach (['Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado'] as $dia)
                <option value="{{ $dia }}" {{ old('dia_semana', $taller->dia_semana ?? '') === $dia ? 'selected' : '' }}>
                    {{ $dia }}
                </option>
            @endforeach
        </select>
        @error('dia_semana') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-3 col-sm-6">
        <label for="hora_inicio" class="form-label">Hora de inicio *</label>
        @php
            $horaActual = old('hora_inicio', isset($taller) ? substr($taller->hora_inicio, 0, 5) : '');
        @endphp
        <select id="hora_inicio" name="hora_inicio"
                class="form-select @error('hora_inicio') is-invalid @enderror">
            <option value="">Seleccionar horario...</option>
            @for ($hora = 9; $hora <= 21; $hora++)
                @foreach ([0, 30] as $minutos)
                    @php $horaOpcion = sprintf('%02d:%02d', $hora, $minutos); @endphp
                    <option value="{{ $horaOpcion }}" {{ $horaActual === $horaOpcion ? 'selected' : '' }}>
                        {{ $horaOpcion }} hs
                    </option>
                @endforeach
            @endfor
        </select>
        @error('hora_inicio') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-3 col-sm-6">
        <label for="duracion_minutos" class="form-label">Duración (min) *</label>
        @php
            $duracionActual = (int) old('duracion_minutos', $taller->duracion_minutos ?? 90);
        @endphp
        <select id="duracion_minutos" name="duracion_minutos"
                class="form-select @error('duracion_minutos') is-invalid @enderror">
            @foreach ([30, 60, 90] as $duracion)
                <option value="{{ $duracion }}" {{ $duracionActual === $duracion ? 'selected' : '' }}>
                    {{ $duracion }} minutos
                </option>
            @endforeach
        </select>
        @error('duracion_minutos') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-3 col-sm-6">
        <label for="cupo" class="form-label">Cupo máximo *</label>
        <input type="number" id="cupo" name="cupo" min="1" max="30"
               value="{{ old('cupo', $taller->cupo ?? 15) }}"
               class="form-control @error('cupo') is-invalid @enderror">
        @error('cupo') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-3 col-sm-6">
        <label for="precio" class="form-label">Precio ($) *</label>
        <input type="number" step="0.01" id="precio" name="precio" min="10000"
               value="{{ old('precio', $taller->precio ?? '') }}"
               class="form-control @error('precio') is-invalid @enderror">
        @error('precio') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-4 col-sm-6">
        <label for="fecha_inicio" class="form-label">Fecha de inicio *</label>
        <input type="date" id="fecha_inicio" name="fecha_inicio"
               value="{{ old('fecha_inicio', isset($taller) ? $taller->fecha_inicio->format('Y-m-d') : '') }}"
               class="form-control @error('fecha_inicio') is-invalid @enderror">
        @error('fecha_inicio') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-12">
        <label for="descripcion" class="form-label">Descripción</label>
        <textarea id="descripcion" name="descripcion" rows="3"
                  class="form-control @error('descripcion') is-invalid @enderror">{{ old('descripcion', $taller->descripcion ?? '') }}</textarea>
        @error('descripcion') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>
