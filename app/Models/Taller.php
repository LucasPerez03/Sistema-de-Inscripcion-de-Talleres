<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Taller extends Model
{
    use HasFactory;

    protected $table = 'talleres';

    protected $fillable = [
        'docente_id',
        'nombre',
        'descripcion',
        'categoria',
        'dia_semana',
        'hora_inicio',
        'duracion_minutos',
        'cupo',
        'precio',
        'fecha_inicio',
    ];

    protected function casts(): array
    {
        return [
            'duracion_minutos' => 'integer',
            'cupo' => 'integer',
            'precio' => 'decimal:2',
            'fecha_inicio' => 'date',
        ];
    }

    public function docente(): BelongsTo
    {
        return $this->belongsTo(Docente::class, 'docente_id');
    }

    public function inscripciones(): HasMany
    {
        return $this->hasMany(Inscripcion::class, 'taller_id');
    }

    protected function cuposDisponibles(): Attribute
    {
        return Attribute::make(
            get: function (): int {
                $inscriptos = $this->inscripciones_count ?? $this->inscripciones()->count();
                return max(0, $this->cupo - $inscriptos);
            }
        );
    }
}