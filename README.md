# Sistema de Inscripciones a Talleres — Centro Cultural El Faro

**Estudiante:** Lucas Ezequiel Pérez Arce  
**Institución:** Centro Cultural El Faro  
**Documentación:** [Especificación de requisitos (SRS)](docs/SRS.md) · [Colección de Postman](docs/api/coleccion-talleres.json)

## Descripción

Aplicación Laravel para consultar talleres culturales, administrar su oferta e inscripciones, y exponer operaciones sobre talleres mediante una API RESTful JSON. Incluye una sección pública, un área de gestión y validaciones para mantener la disponibilidad y consistencia de las inscripciones.

### Reglas de negocio principales

1. **Cupos disponibles:** no se acepta una inscripción si el taller está completo.
2. **Email único por taller:** una dirección de correo solo puede inscribirse una vez en cada taller; puede utilizarse en talleres distintos.
3. **Cupo mínimo al editar:** no se puede reducir el cupo por debajo de la cantidad de alumnos ya inscriptos.
4. **Eliminación protegida:** no se puede eliminar un taller que tenga inscripciones asociadas.

Además, la aplicación valida que el precio sea de al menos $10.000, que las duraciones sean de 30, 60 o 90 minutos, y que los horarios comiencen en intervalos de 30 minutos. También impide superposiciones de horario para un mismo docente y día, capitaliza la primera letra del nombre y la categoría, y acepta únicamente dígitos en el teléfono opcional.

## Requisitos

- PHP 8.3 o superior y Composer.
- MySQL para el entorno de desarrollo.
- No requiere autenticación, Docker ni `npm run build`.

## Instalación y ejecución

1. **Clonar el repositorio:**

   ```bash
   git clone https://github.com/LucasPerez03/Sistema-de-Inscripcion-de-Talleres.git
   cd Sistema-de-Inscripcion-de-Talleres
   ```

2. **Instalar las dependencias PHP:**

   ```bash
   composer install
   ```

3. **Crear el archivo de entorno:**

   ```bash
   cp .env.example .env
   ```

   En Windows PowerShell, también podés usar:

   ```powershell
   Copy-Item .env.example .env
   ```

4. **Generar la clave de la aplicación:**

   ```bash
   php artisan key:generate
   ```

5. **Crear la base de datos `el_faro_talleres` en MySQL** y revisar en `.env` las credenciales de conexión. La configuración de referencia es:

   ```dotenv
   APP_LOCALE=es
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=el_faro_talleres
   DB_USERNAME=root
   DB_PASSWORD=
   ```

   Ajustá `DB_USERNAME` y `DB_PASSWORD` según la instalación local de MySQL.

6. **Crear las tablas y cargar los datos de ejemplo:**

   ```bash
   php artisan migrate:fresh --seed
   ```

   Este comando recrea las tablas de la base configurada y carga docentes, talleres e inscripciones de demostración.

7. **Iniciar el servidor local:**

   ```bash
   php artisan serve
   ```

   Abrí `http://127.0.0.1:8000` en el navegador.

## Tests automatizados

Ejecutá la suite con:

```bash
php artisan test
```

La configuración de [phpunit.xml](phpunit.xml) define SQLite con `DB_DATABASE=:memory:` para el entorno de testing. Los tests que usan `RefreshDatabase` trabajan sobre esa base temporal en memoria, por lo que no modifican la base MySQL de desarrollo.

## Rutas web

Las rutas web están definidas en [routes/web.php](routes/web.php). El panel de gestión no requiere autenticación.

| Método | URL | Nombre de ruta | Controlador |
|---|---|---|---|
| GET | `/` | `inicio` | `PaginaController@inicio` |
| GET | `/talleres` | `talleres.publico` | `PaginaController@talleres` |
| GET | `/talleres/{taller}` | `talleres.detalle` | `PaginaController@detalle` |
| GET | `/contacto` | `contacto` | `PaginaController@contacto` |
| GET | `/gestion/talleres` | `talleres.index` | `TallerController@index` |
| GET | `/gestion/talleres/create` | `talleres.create` | `TallerController@create` |
| POST | `/gestion/talleres` | `talleres.store` | `TallerController@store` |
| GET | `/gestion/talleres/{taller}/edit` | `talleres.edit` | `TallerController@edit` |
| PUT/PATCH | `/gestion/talleres/{taller}` | `talleres.update` | `TallerController@update` |
| DELETE | `/gestion/talleres/{taller}` | `talleres.destroy` | `TallerController@destroy` |
| POST | `/talleres/{taller}/inscripciones` | `inscripciones.store` | `InscripcionController@store` |
| GET | `/gestion/talleres/{taller}/inscripciones` | `inscripciones.index` | `InscripcionController@index` |
| DELETE | `/gestion/inscripciones/{inscripcion}` | `inscripciones.destroy` | `InscripcionController@destroy` |

## API RESTful

La API está definida en [routes/api.php](routes/api.php). Todos los requests deben incluir `Accept: application/json`; para enviar un cuerpo JSON, agregá también `Content-Type: application/json`. No se requiere autenticación.

| Método | URL | Descripción | Códigos HTTP |
|---|---|---|---|
| GET | `/api/talleres` | Lista los talleres con docente y cupos disponibles. | `200` |
| GET | `/api/talleres/{taller}` | Devuelve el detalle de un taller. | `200`, `404` |
| POST | `/api/talleres` | Crea un taller. | `201`, `422` |
| PUT/PATCH | `/api/talleres/{taller}` | Actualiza un taller existente. | `200`, `404`, `422` |
| DELETE | `/api/talleres/{taller}` | Elimina un taller si no tiene inscriptos. | `204`, `404`, `409` |
| POST | `/api/talleres/{taller}/inscripciones` | Registra una inscripción. | `201`, `404`, `422` |

Los siguientes ejemplos usan datos compatibles con las validaciones actuales. Los identificadores y marcas de tiempo de las respuestas son ilustrativos y los valores válidos dependen de los registros existentes.

### Crear un taller — `POST /api/talleres`

**Request**

```json
{
  "docente_id": 1,
  "nombre": "Fotografía Urbana",
  "descripcion": "Recorridos fotográficos por la ciudad.",
  "categoria": "Fotografía",
  "dia_semana": "Sábado",
  "hora_inicio": "10:00",
  "duracion_minutos": 90,
  "cupo": 12,
  "precio": 25000,
  "fecha_inicio": "2026-12-22"
}
```

**Response — `201 Created`**

```json
{
  "id": 16,
  "docente_id": 1,
  "nombre": "Fotografía Urbana",
  "descripcion": "Recorridos fotográficos por la ciudad.",
  "categoria": "Fotografía",
  "dia_semana": "Sábado",
  "hora_inicio": "10:00:00",
  "duracion_minutos": 90,
  "cupo": 12,
  "precio": "25000.00",
  "fecha_inicio": "2026-12-22T00:00:00.000000Z",
  "created_at": "2026-12-15T18:00:00.000000Z",
  "updated_at": "2026-12-15T18:00:00.000000Z",
  "inscripciones_count": 0,
  "cupos_disponibles": 12,
  "docente": {
    "id": 1,
    "nombre": "Nombre del docente",
    "email": "docente@example.com",
    "especialidad": "Fotografía",
    "created_at": "2026-12-15T18:00:00.000000Z",
    "updated_at": "2026-12-15T18:00:00.000000Z"
  }
}
```

### Inscribir a un alumno — `POST /api/talleres/16/inscripciones`

**Request**

```json
{
  "nombre_alumno": "María Gómez",
  "email": "maria.gomez@example.com",
  "telefono": "1155554321"
}
```

**Response — `201 Created`**

```json
{
  "id": 1,
  "taller_id": 16,
  "nombre_alumno": "María Gómez",
  "email": "maria.gomez@example.com",
  "telefono": "1155554321",
  "created_at": "2026-12-15T18:05:00.000000Z",
  "updated_at": "2026-12-15T18:05:00.000000Z"
}
```

### Intentar eliminar un taller con inscriptos — `DELETE /api/talleres/16`

**Response — `409 Conflict`**

```json
{
  "message": "No se puede eliminar un taller que tiene alumnos inscriptos."
}
```

## Diagrama entidad-relación

![DER](docs/der.png)

La fuente editable del diagrama es [docs/der.dbml](docs/der.dbml).

## Capturas de pantalla

1. **Inicio del Centro Cultural El Faro**

   ![1. Página de inicio](docs/capturas/01-inicio.png)

2. **Listado de talleres y filtro por categoría**

   ![2. Talleres con filtro](docs/capturas/02-talleres-filtro.png)

3. **Detalle de un taller y formulario de inscripción**

   ![3. Detalle del taller](docs/capturas/03-detalle-taller.png)

4. **Validación del formulario de inscripción**

   ![4. Validación de inscripción](docs/capturas/04-inscripcion-validacion.png)

5. **Inscripción a un taller completo**

   ![5. Taller completo](docs/capturas/05-inscripcion-completo.png)

6. **Gestión y listado de talleres**

   ![6. Gestión de talleres](docs/capturas/06-gestion-talleres.png)

7. **Edición de un taller**

   ![7. Editar taller](docs/capturas/07-editar-taller.png)

8. **Bloqueo de eliminación de un taller con inscriptos**

   ![8. Eliminación bloqueada](docs/capturas/08-eliminar-con-inscriptos.png)

9. **Listado de alumnos inscriptos**

   ![9. Inscriptos](docs/capturas/09-listado-inscriptos.png)

10. **Respuesta exitosa de la API**

    ![10. API con respuesta 201](docs/capturas/10-api-201.png)

11. **Respuesta de validación de la API**

    ![11. API con respuesta 422](docs/capturas/11-api-422.png)

12. **Tests automatizados ejecutados correctamente**

    ![12. Tests en verde](docs/capturas/12-tests-verde.png)
