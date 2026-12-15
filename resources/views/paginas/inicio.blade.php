@extends('layouts.app')

@section('titulo', 'Inicio — Centro Cultural El Faro')

@section('contenido')
    <section class="home-hero">
        <div class="hero-copy">
            <p class="eyebrow"><span class="eyebrow-line"></span> Cultura que nos reúne</p>
            <h1>Un espacio para <em>hacer</em>, aprender y compartir.</h1>
            <p class="hero-intro">
                Un lugar abierto a la comunidad donde las ideas toman forma y cada encuentro inspira algo nuevo.
            </p>
            <a href="{{ route('talleres.publico') }}" class="btn btn-primary btn-lg hero-cta">
                Descubrí los talleres <span class="material-symbols-outlined" aria-hidden="true">arrow_forward</span>
            </a>
        </div>
        <div class="hero-art" aria-hidden="true">
            <div class="hero-art-composition">
                <div class="hero-art-icon hero-art-icon-arts">
                    <span class="material-symbols-outlined">palette</span>
                    <small>Artes</small>
                </div>
                <div class="hero-art-icon hero-art-icon-photo">
                    <span class="material-symbols-outlined">photo_camera</span>
                    <small>Fotografía</small>
                </div>
                <div class="hero-art-icon hero-art-icon-theatre">
                    <span class="material-symbols-outlined">theater_comedy</span>
                    <small>Escena</small>
                </div>
            </div>
            <span class="hero-art-caption">Aprender haciendo, siempre.</span>
        </div>
        <div class="hero-index">01 <span>—</span> 03</div>
    </section>

    <section class="home-values">
        <div class="section-heading">
            <p class="eyebrow">El Faro por dentro</p>
            <h2>Un lugar para encontrarse.</h2>
        </div>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="value-card h-100">
                    <span class="value-icon material-symbols-outlined" aria-hidden="true">palette</span>
                    <div class="card-body">
                        <p class="value-number">01 / CREAR</p>
                        <h3 class="card-title">Diversidad artística</h3>
                        <p class="card-text">Propuestas para todos los niveles, desde iniciación hasta perfeccionamiento.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="value-card h-100">
                    <span class="value-icon value-icon-blue material-symbols-outlined" aria-hidden="true">groups</span>
                    <div class="card-body">
                        <p class="value-number">02 / COMPARTIR</p>
                        <h3 class="card-title">Grupos cercanos</h3>
                        <p class="card-text">Cupos limitados para encontrarnos, intercambiar y aprender en comunidad.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="value-card h-100">
                    <span class="value-icon value-icon-green material-symbols-outlined" aria-hidden="true">event_available</span>
                    <div class="card-body">
                        <p class="value-number">03 / PARTICIPAR</p>
                        <h3 class="card-title">Inscripción simple</h3>
                        <p class="card-text">Consultá horarios, precios y cupos; sumate a la actividad que te inspira.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
