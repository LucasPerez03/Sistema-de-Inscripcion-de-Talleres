# Especificación de Requisitos de Software (SRS)
## Sistema de Inscripciones a Talleres — Centro Cultural El Faro

**Autor:** Lucas Ezequiel Pérez Arce  
**Estándar de referencia:** IEEE 830 / ISO/IEC/IEEE 29148 (versión simplificada)  
**Fecha:** Diciembre 2026  

---

## 1. Introducción

### 1.1 Propósito
Este documento especifica los requisitos funcionales, reglas de negocio y requisitos no funcionales del sistema web y la API RESTful de inscripciones a talleres del **Centro Cultural El Faro**, desarrollado en Laravel. Sirve como guía de desarrollo, validación y pruebas del sistema.

### 1.2 Alcance del sistema
El sistema permite:
- **Parte pública:** consultar información del centro cultural, explorar el catálogo de talleres con filtro por categoría, ver el detalle de cada taller e inscribirse como alumno.
- **Gestión interna (ABM):** crear, listar, editar y eliminar talleres, así como visualizar y cancelar inscripciones por taller.
- **API RESTful:** exponer los datos de talleres e inscripciones en formato JSON para su consumo externo.
- **Pruebas:** validar el funcionamiento mediante una colección de pruebas HTTP y una suite de tests automatizados.

Quedan **fuera de alcance**: autenticación de usuarios (login/roles/tokens), ABM de docentes (se cargan vía seeder), edición de inscripciones, lista de espera, pasarela de pagos, envío de correos electrónicos, frontend con frameworks JS (Vue/React) y deploy en servidor productivo.

### 1.3 Definiciones y siglas
- **ABM:** Alta, Baja y Modificación (equivalente a CRUD).
- **API RESTful:** Interfaz de programación de aplicaciones basada en arquitectura REST con intercambio de datos en JSON.
- **DER:** Diagrama Entidad-Relación.
- **MVC:** Patrón arquitectónico Modelo-Vista-Controlador.
- **ORM:** Mapeo Objeto-Relacional (Eloquent en Laravel).
- **RF / RNF / RN:** Requisito Funcional / Requisito No Funcional / Regla de Negocio.

---

## 2. Descripción general

### 2.1 Perspectiva del producto
Aplicación monolítica web desarrollada con el framework **Laravel** bajo el patrón MVC, que comparte la misma base de datos relacional (**MySQL**) y capa de modelos tanto para las vistas Blade como para la API RESTful.

### 2.2 Tipos de usuario
- **Visitante / Alumno:** accede a las páginas públicas, filtra talleres por categoría, consulta disponibilidad y completa el formulario de inscripción.
- **Administración del centro:** gestiona el catálogo de talleres (alta, listado con ocupación, edición y baja) y administra las inscripciones registradas (consulta y cancelación).
- **Cliente de la API:** aplicación externa o cliente HTTP (Thunder Client / Postman) que consume los endpoints JSON para consultar, crear, modificar o eliminar talleres y registrar inscripciones.

### 2.3 Restricciones
- **Framework:** Laravel 13.46.0 * con PHP 8.2+.
- **Base de datos:** MySQL (gestionado localmente mediante XAMPP) para desarrollo y base aislada para pruebas automatizadas.
- **Sin autenticación:** tanto el panel de gestión web como los endpoints de la API son de acceso público.
- **Entorno:** el proyecto debe levantarse desde cero con `php artisan migrate:fresh --seed` y pasar `php artisan test` sin errores.

### 2.4 Supuestos
- Los docentes existen previamente en la base de datos mediante seeders (mínimo 5 docentes).
- El centro cultural dicta talleres de lunes a sábado con duraciones entre 30 y 240 minutos y cupos entre 1 y 30 alumnos.
- Cada inscripción corresponde a un único alumno identificado por su dirección de correo electrónico dentro de un taller.

---

## 3. Requisitos funcionales

### Parte pública

#### RF-01: Visualización de páginas institucionales
- **Descripción:** El sistema debe mostrar una página de inicio con la presentación del Centro Cultural El Faro y una página de contacto/ubicación con dirección, horarios y teléfono, compartiendo un layout Blade común.
- **Entradas:** Solicitud HTTP GET a `/` y `/contacto`.
- **Resultado esperado:** Renderizado de las vistas correspondientes con encabezado, navegación y pie de página comunes.
- **Criterio de aceptación:** Ambas rutas responden con código HTTP `200` y muestran la navegación funcional hacia todas las secciones.

#### RF-02: Listado público de talleres y filtro por categoría
- **Descripción:** El sistema debe listar todos los talleres almacenados en la base de datos mostrando nombre, categoría, docente, día y horario, precio y cupos disponibles, permitiendo filtrar por categoría.
- **Entradas:** Solicitud HTTP GET a `/talleres` (opcionalmente con parámetro `categoria`).
- **Resultado esperado:** Listado completo de talleres o filtrado por la categoría seleccionada.
- **Criterio de aceptación:** Al seleccionar una categoría (ej. *Fotografía*), solo se muestran los talleres pertenecientes a esa categoría y el código de respuesta es `200`.

#### RF-03: Detalle de taller
- **Descripción:** El sistema debe mostrar la información completa de un taller específico junto con sus cupos disponibles y el formulario de inscripción.
- **Entradas:** Solicitud HTTP GET a `/talleres/{taller}`.
- **Resultado esperado:** Vista con descripción completa, docente, fecha de inicio, duración, horario, precio, cupos disponibles y formulario de inscripción.
- **Criterio de aceptación:** Si el taller existe responde `200` con todos sus datos; si el ID no existe responde `404`.

### Gestión de talleres (ABM)

#### RF-04: Listado de gestión de talleres
- **Descripción:** El sistema debe mostrar una tabla administrativa con todos los talleres y su relación de inscriptos sobre cupo máximo (ej. `8/12`), junto con acciones para ver inscriptos, editar y eliminar.
- **Entradas:** Solicitud HTTP GET a la ruta de gestión de talleres.
- **Resultado esperado:** Listado con el conteo real de inscripciones por taller cargado de forma eficiente.
- **Criterio de aceptación:** El conteo mostrado coincide exactamente con la cantidad de registros en la tabla `inscripciones` para cada taller.

#### RF-05: Alta de taller
- **Descripción:** El sistema debe permitir crear un nuevo taller mediante un formulario con: nombre, descripción, categoría, docente (select), día de la semana, hora de inicio, duración, cupo, precio y fecha de inicio.
- **Entradas:** Datos del formulario enviados por POST.
- **Resultado esperado:** Validación de datos, persistencia en la tabla `talleres` y redirección al listado con mensaje flash de éxito.
- **Criterio de aceptación:** Con datos válidos se guarda el registro en la base de datos y se redirige con mensaje de confirmación; con datos inválidos se muestran los errores con `@error` conservando los valores con `old()`.

#### RF-06: Edición de taller
- **Descripción:** El sistema debe permitir modificar los datos de un taller existente.
- **Entradas:** Datos actualizados enviados por PUT/PATCH para un `{taller}`.
- **Resultado esperado:** Actualización del registro en base de datos y redirección con mensaje flash de éxito, respetando la regla de cupo mínimo (`RN-03`).
- **Criterio de aceptación:** Si se intenta reducir el cupo por debajo de la cantidad de inscriptos actuales, el sistema rechaza la edición y muestra un mensaje de error.

#### RF-07: Baja de taller
- **Descripción:** El sistema debe permitir eliminar un taller existente siempre que no tenga inscripciones asociadas (`RN-04`).
- **Entradas:** Solicitud DELETE sobre un `{taller}`.
- **Resultado esperado:** Eliminación del registro y redirección con mensaje de éxito, o redirección con mensaje de error si posee inscriptos.
- **Criterio de aceptación:** Un taller sin inscriptos se elimina de la base de datos; un taller con al menos un inscripto permanece en la base de datos y muestra el error correspondiente.

### Inscripciones

#### RF-08: Registro de inscripción
- **Descripción:** El sistema debe permitir inscribir a un alumno desde el detalle de un taller ingresando nombre del alumno, email y teléfono (opcional).
- **Entradas:** Solicitud POST con `nombre_alumno`, `email` y `telefono`.
- **Resultado esperado:** Creación del registro en `inscripciones` si se cumplen `RN-01` y `RN-02`, y redirección con mensaje flash de confirmación.
- **Criterio de aceptación:** Si el taller está completo o el email ya está inscripto en ese taller, no se crea el registro y se muestra un mensaje de error claro.

#### RF-09: Listado y cancelación de inscripciones
- **Descripción:** El sistema debe listar los alumnos inscriptos en un taller ordenados por fecha de inscripción (`created_at`) y permitir cancelar (eliminar) cualquier inscripción.
- **Entradas:** Solicitud GET para listar inscriptos de un `{taller}` y solicitud DELETE para eliminar una `{inscripcion}`.
- **Resultado esperado:** Visualización ordenada de inscriptos y eliminación efectiva al cancelar, liberando un cupo en el taller.
- **Criterio de aceptación:** Al cancelar una inscripción, el registro desaparece del listado y los cupos disponibles del taller aumentan en 1.

---

## 4. Reglas de negocio

| Código | Descripción | Requisitos funcionales donde interviene |
| :--- | :--- | :--- |
| **RN-01** | No se puede inscribir a ningún alumno en un taller sin cupo disponible (`inscripciones_count >= cupo`). | RF-08 y API (`POST /api/talleres/{taller}/inscripciones`) |
| **RN-02** | Un mismo email no puede inscribirse dos veces en el mismo taller (sí puede inscribirse en talleres distintos). Respaldado por índice único compuesto `unique(['taller_id', 'email'])`. | RF-08 y API (`POST /api/talleres/{taller}/inscripciones`) |
| **RN-03** | Al editar un taller, el nuevo cupo no puede ser menor a la cantidad de inscriptos actuales. | RF-06 y API (`PUT /api/talleres/{taller}`) |
| **RN-04** | No se puede eliminar un taller que tenga al menos una inscripción asociada. | RF-07 y API (`DELETE /api/talleres/{taller}`) |

---

## 5. Requisitos no funcionales

- **RNF-01 (Arquitectura MVC):** Separación estricta de responsabilidades con `PaginaController`, `TallerController`, `InscripcionController` y controladores de API en `App\Http\Controllers\Api`. Sin lógica de negocio en rutas ni consultas en vistas Blade.
- **RNF-02 (Rendimiento y consultas N+1):** Todos los listados (web y API) deben utilizar *eager loading* (`with()`) y conteos agregados (`withCount()`) para evitar consultas N+1.
- **RNF-03 (Validación y seguridad):** Uso obligatorio de `$request->validated()`, protección `@csrf` en formularios, directivas `@method('PUT')` / `@method('DELETE')` y `$fillable` definido en todos los modelos.
- **RNF-04 (Formato y códigos HTTP de la API):** Todas las respuestas de la API deben devolverse en formato JSON con códigos de estado HTTP semánticos (`200`, `201`, `204`, `404`, `409`, `422`).
- **RNF-05 (Consistencia de datos):** El esquema de base de datos debe garantizar integridad referencial mediante claves foráneas (`constrained()`) e índice único compuesto en `inscripciones`.
- **RNF-06 (Reproducibilidad y testing):** El proyecto debe inicializarse con `php artisan migrate:fresh --seed` generando al menos 5 docentes, 15 talleres y 60 inscripciones (incluyendo al menos un taller lleno y uno vacío), y superar la suite de 6 tests automatizados con `RefreshDatabase`.

---

## 6. Interfaz de la API

Todos los endpoints requieren el encabezado `Accept: application/json` y no requieren autenticación.

| Método | URL | Descripción | Códigos de respuesta |
| :--- | :--- | :--- | :--- |
| `GET` | `/api/talleres` | Listado de talleres con su docente | `200` |
| `GET` | `/api/talleres/{taller}` | Detalle de un taller con sus cupos disponibles | `200`, `404` |
| `POST` | `/api/talleres` | Crear un nuevo taller | `201`, `422` |
| `PUT` | `/api/talleres/{taller}` | Modificar un taller existente (valida `RN-03`) | `200`, `404`, `422` |
| `DELETE` | `/api/talleres/{taller}` | Eliminar un taller (valida `RN-04`) | `204`, `404`, `409` |
| `POST` | `/api/talleres/{taller}/inscripciones` | Inscribir un alumno (valida `RN-01` y `RN-02`) | `201`, `404`, `422` |
