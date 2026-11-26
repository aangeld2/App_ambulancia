# App de ambulancias

Sistema web para reportar accidentes y coordinar el envío de ambulancias, con un panel distinto para cada rol.

## Tecnologías

- PHP y MySQL
- HTML y CSS
- Leaflet (mapas) con geocodificación para ubicar los incidentes

## Roles

| Rol | Qué hace |
|---|---|
| Asistente de control | Registra el incidente con un formulario y ubica el lugar en el mapa |
| Operario de localización | Consulta los recursos y las ambulancias disponibles |
| Operador logístico | Selecciona el incidente y le asigna una ambulancia |
| Operador de radio | Guía a la ambulancia con instrucciones |
| Auxiliar | Ve los incidentes que tiene asignados |

Al iniciar sesión, cada usuario entra al panel de su rol.

## Base de datos

Script en `ambulance_service.sql`, con las tablas `users`, `incident_reports`, `ambulances`, `assignments` y `radio_instructions`.

## Cómo correrlo

1. Instala XAMPP (o cualquier servidor con PHP y MySQL).
2. Importa `ambulance_service.sql` en phpMyAdmin.
3. Copia la carpeta `v6_CSS` a `htdocs`.
4. Ajusta los datos de conexión en `db_connect.php` y `db.php`.
5. Abre `http://localhost/v6_CSS`.

## Seguridad

- Las contraseñas se guardan cifradas (`password_hash` / `password_verify`).
- Pendiente: usar consultas preparadas en el registro y en el panel de radio para evitar inyección SQL.
