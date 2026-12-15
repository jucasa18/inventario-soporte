# Sistema de Inventario y Soporte Técnico

Sistema web desarrollado con **Laravel 12** para administrar el inventario de equipos tecnológicos y gestionar las solicitudes de soporte técnico de una organización.

La plataforma permite controlar empleados, usuarios, equipos, tickets de soporte, asignaciones, seguimiento de incidencias y notificaciones automáticas por correo electrónico.

## Características principales

### Administración de usuarios y empleados
- Registro, consulta, edición y baja de empleados.
- Administración de cuentas de acceso.
- Asignación de roles y permisos.
- Activación y desactivación de usuarios.
- Generación de credenciales temporales para nuevas cuentas.

### Gestión de tickets de soporte
- Registro de solicitudes de soporte técnico.
- Generación automática de folios.
- Clasificación por categoría y prioridad.
- Asignación de tickets a técnicos.
- Seguimiento del estado de cada solicitud.
- Consulta del historial de atención.
- Registro de comentarios y actividades.

### Atención y resolución de incidencias
- Actualización del estado del ticket por el técnico asignado.
- Registro de soluciones.
- Adjuntar fotografías y documentos como evidencia.
- Validación de la solución por parte del empleado solicitante.
- Rechazo de soluciones y reapertura del ticket.
- Cierre definitivo después de la confirmación del empleado.

### Notificaciones por correo electrónico
- Notificación al técnico cuando recibe un ticket.
- Notificación al empleado cuando su solicitud es asignada.
- Aviso cuando la solución está lista para validación.
- Notificación al técnico cuando el empleado rechaza la solución.
- Confirmación de cierre del ticket.
- Historial de correos enviados y fallidos.

### Seguridad y auditoría
- Autenticación de usuarios.
- Control de acceso basado en roles.
- Protección de rutas y operaciones.
- Registro de inicios de sesión y cierres de sesión.
- Registro de operaciones de creación, actualización y eliminación.
- Almacenamiento privado de evidencias y archivos adjuntos.

### Consultas y reportes
- Listado y consulta de tickets.
- Historial de atención.
- Historial de notificaciones por correo.
- Generación de comprobantes de tickets en PDF.
- Paginación de registros.

## Roles del sistema

| Rol | Funciones |
|---|---|
| Administrador | Acceso completo, administración de usuarios, empleados y tickets. |
| Supervisor | Supervisión y seguimiento de las solicitudes de soporte. |
| Técnico de soporte | Atención, actualización y resolución de tickets asignados. |
| Empleado | Registro de solicitudes y consulta de su estado; confirmación o rechazo de soluciones. |

## Flujo de atención de tickets

1. El empleado registra una solicitud de soporte.
2. El administrador asigna el ticket a un técnico.
3. El técnico recibe una notificación por correo.
4. El técnico atiende la incidencia y registra sus actividades.
5. El técnico registra la solución y adjunta evidencias.
6. El empleado recibe una notificación para validar la solución.
7. El empleado confirma la solución o la rechaza.
8. Si la solución es confirmada, el ticket se cierra.
9. Si la solución es rechazada, el ticket regresa a atención.

## Tecnologías utilizadas

| Tecnología | Uso |
|---|---|
| PHP 8.5 | Lenguaje de programación |
| Laravel 12 | Framework backend |
| MySQL / MariaDB | Base de datos |
| Bootstrap 5.3 | Interfaz de usuario |
| Blade | Motor de plantillas |
| JavaScript | Interactividad |
| Composer | Administración de dependencias |
| Git y GitHub | Control de versiones |
| SMTP | Envío de notificaciones por correo |
| DomPDF | Generación de documentos PDF |

## Requisitos del sistema

- PHP 8.2 o superior.
- Composer.
- MySQL o MariaDB.
- Node.js y npm (si se requiere compilar los recursos frontend).
- Servidor local como XAMPP o servidor web compatible.
- Extensiones PHP requeridas por Laravel y sus dependencias.

## Instalación

### 1. Clonar el repositorio

bash
git clone https://github.com/jucasa18/inventario-soporte.git


### 2. Entrar al proyecto

bash
cd inventario-soporte


### 3. Instalar dependencias

bash
composer install


### 4. Crear el archivo de configuración

bash
copy .env.example .env


### 5. Generar la clave de aplicación

bash
php artisan key:generate


### 6. Configurar la base de datos

Editar el archivo `.env` con los datos de conexión:

dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=inventario_soporte
DB_USERNAME=root
DB_PASSWORD=


Crear previamente la base de datos `inventario_soporte` en MySQL o MariaDB.

### 7. Ejecutar las migraciones y datos iniciales

bash
php artisan migrate --seed


### 8. Crear el enlace de almacenamiento

bash
php artisan storage:link


### 9. Configurar el correo electrónico

Configurar los datos SMTP en el archivo `.env`:

dotenv
MAIL_MAILER=smtp
MAIL_HOST=servidor-smtp
MAIL_PORT=465
MAIL_USERNAME=correo-institucional
MAIL_PASSWORD=contraseña
MAIL_ENCRYPTION=ssl
MAIL_FROM_ADDRESS=correo-institucional
MAIL_FROM_NAME="${APP_NAME}"


Sustituir los valores por los datos reales del proveedor de correo. Nunca publicar credenciales en GitHub.

### 10. Limpiar la configuración

bash
php artisan optimize:clear


### 11. Iniciar el servidor

bash
php artisan serve


Abrir en el navegador:

text
http://127.0.0.1:8000


## Estructura principal del proyecto

text
inventario-soporte/
│
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   └── Middleware/
│   ├── Mail/
│   ├── Models/
│   └── Providers/
│
├── config/
│
├── database/
│   ├── migrations/
│   └── seeders/
│
├── resources/
│   └── views/
│       ├── empleado/
│       ├── employees/
│       ├── emails/
│       ├── layouts/
│       ├── supervisor/
│       ├── tecnico/
│       ├── tickets/
│       └── users/
│
├── routes/
│   └── web.php
│
├── storage/
│
├── .env.example
├── composer.json
└── README.md


## Seguridad

- El archivo `.env` no debe subirse al repositorio.
- No compartir contraseñas ni credenciales SMTP.
- Los archivos de evidencia de tickets deben mantenerse en almacenamiento privado.
- Los permisos deben respetarse mediante los roles establecidos.
- En producción, utilizar `APP_DEBUG=false` y HTTPS.

## Repositorio

GitHub: https://github.com/jucasa18/inventario-soporte

## Estado del proyecto

Proyecto en desarrollo, con módulos de administración, gestión de empleados, control de usuarios y flujo de atención de tickets implementados.

## Autoría

Desarrollado como sistema de gestión de inventario y soporte técnico.