@extends('layouts.app')

@section('titulo', 'Contacto — Centro Cultural El Faro')

@section('contenido')
    <section class="page-heading">
        <p class="eyebrow">Estamos cerca</p>
        <h1>Contacto y ubicación</h1>
        <p class="heading-subtitle">Las puertas del Faro siempre están abiertas.</p>
    </section>

    <div class="contact-layout row g-4">
        <div class="col-lg-7">
            <div class="contact-card">
                <p class="eyebrow">Encontranos</p>
                <h2>Nos vemos en el barrio.</h2>
                <div class="contact-list">
                    <p><span class="contact-icon material-symbols-outlined" aria-hidden="true">location_on</span><span><strong>Dirección</strong>Av. Cabildo 2450, CABA, Buenos Aires</span></p>
                    <p><span class="contact-icon material-symbols-outlined" aria-hidden="true">schedule</span><span><strong>Horarios de atención</strong>Lunes a sábado de 9:00 a 21:00 hs</span></p>
                    <p><span class="contact-icon material-symbols-outlined" aria-hidden="true">call</span><span><strong>Teléfono</strong>(011) 4782-5590</span></p>
                    <p><span class="contact-icon material-symbols-outlined" aria-hidden="true">mail</span><span><strong>Email</strong>info@centroculturalelfaro.org.ar</span></p>
                </div>
            </div>
        </div>
        <div class="col-lg-5">
            <aside class="getting-here">
                <span class="material-symbols-outlined getting-here-icon" aria-hidden="true">directions_walk</span>
                <div class="getting-here-copy">
                    <p class="eyebrow">Cómo llegar</p>
                    <h2>A un paso de todo.</h2>
                    <p>A dos cuadras de la estación Juramento (Subte D) y con acceso por líneas de colectivo 29, 41, 59, 60, 68 y 152.</p>
                </div>
                <div class="map-container">
                    <iframe
                        title="Mapa de ubicación del Centro Cultural El Faro"
                        src="https://www.google.com/maps?q=Av.+Cabildo+2450,+CABA,+Buenos+Aires&output=embed"
                        loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade"
                        allowfullscreen>
                    </iframe>
                </div>
            </aside>
        </div>
    </div>
@endsection
