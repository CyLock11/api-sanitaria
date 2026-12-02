# API Sanitaria

API REST desarrollada con Laravel para simular la gestión de datos médicos de un servicio público de salud.

Incluye registro y login con tokens, acceso diferenciado para pacientes y médicos, datos biométricos e historial médico. Las peticiones se prueban desde Postman.

## Requisitos

- PHP 8.4
- Composer
- Laravel Herd
- Postman

## Instalación

Clona el repositorio y entra en la carpeta del proyecto:

```bash
git clone URL_DEL_REPOSITORIO
cd apisanitaria
```

Instala las dependencias:

```bash
composer install
```

Crea el archivo de configuración local y genera la clave de Laravel:

```bash
copy .env.example .env
php artisan key:generate
```

Configura la base de datos en `.env`. Después, crea las tablas y carga los datos de ejemplo:

```bash
php artisan migrate
php artisan db:seed
```

Con Herd, la URL local de este proyecto es:

```text
http://apisanitaria.test
```

Si Herd asigna otra URL al proyecto, úsala como `base_url` en el Environment de Postman.

## Datos de demostración

| Rol | Email | Contraseña |
|---|---|---|
| Médico | `medico@salud.test` | `Medico123!` |
| Paciente | `paciente1@salud.test` | `Paciente123!` |
| Paciente | `paciente2@salud.test` | `Paciente123!` |

El seeder crea al médico, a dos pacientes y una entrada inicial en el historial de cada paciente.

## Colección de Postman

La colección exportada está en:

```text
postman/API Sanitaria.postman_collection.json
```

Para usarla:

1. En Postman, importa ese archivo como colección.
2. Crea y selecciona un Environment llamado `API Sanitaria`.
3. Añade la variable `base_url` con el valor `http://apisanitaria.test`.
4. Deja `doctor_token` y `patient_token` vacías inicialmente.
5. Envía las peticiones **Login médico** y **Login paciente**. Sus scripts guardan automáticamente los tokens en el Environment.
6. Usa esos tokens en las peticiones privadas mediante **Authorization → Bearer Token**.

Ejecuta las peticiones en este orden:

1. Registro de paciente
2. Login médico
3. Login paciente
4. Consultar ficha e historial propios
5. Actualizar peso y altura
6. Consultar ficha completa de Lucía
7. Añadir entrada al historial
8. Actualizar alergias
9. Consultar otra vez la ficha completa para ver los cambios
10. Comprobar el `401` sin token
11. Comprobar el `403` usando el token del paciente en una ruta médica

El registro requiere un email que no exista. Si ya lo registraste, cambia el correo para repetir la petición.

## Endpoints

| Método | Ruta | Acceso | Descripción |
|---|---|---|---|
| `POST` | `/api/register` | Público | Registrar un paciente |
| `POST` | `/api/login` | Público | Iniciar sesión y obtener un token |
| `GET` | `/api/patient/me` | Token | Consultar la ficha y el historial propios |
| `PATCH` | `/api/patient/me/vitals` | Token | Actualizar peso o altura |
| `GET` | `/api/doctor/patients/{id}` | Token de médico | Consultar la ficha y el historial de un paciente |
| `POST` | `/api/doctor/patients/{id}/history` | Token de médico | Añadir una entrada al historial |
| `PATCH` | `/api/doctor/patients/{id}/allergies` | Token de médico | Actualizar las alergias de un paciente |

Las rutas privadas aceptan el token como Bearer Token. El middleware también admite el token en el cuerpo o como parámetro `token`.

## Formato de respuesta

Las respuestas usan esta estructura:

```json
{
  "success": true,
  "message": "Login correcto",
  "data": {}
}
```

Los errores incluyen también `success`, `message` y `data`. Una petición sin token devuelve `401`; un paciente que intenta acceder a una ruta exclusiva de médico devuelve `403`.