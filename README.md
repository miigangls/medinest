# MediNest — Sistema de Citas Médicas Online

Aplicación web para agendar citas médicas en línea: el paciente elige consultorio, médico, fecha y hora disponible, y recibe un código de cita para consultar su estado. Incluye panel administrativo con AdminLTE y usuarios por roles.

## Stack

- **PHP 7.4** + PDO (sin framework)
- **MySQL 8.0**
- **JavaScript** (fetch API / AJAX)
- **Bootstrap 5** (sitio público) y **AdminLTE 3.2** (panel admin, vía CDN)
- **Docker** + docker compose (opcional, para correrlo localmente)

## Módulos

**Sitio público**

- Inicio con contenido editable (gestor del inicio)
- Consultorios y médicos con filtros
- Reserva de citas con horarios disponibles en tiempo real
- Consulta de cita por código

**Panel administrativo**

- Dashboard con estadísticas y gráfica de citas por mes
- Gestor de Consultorios (CRUD)
- Gestor de Doctores (CRUD + agenda + cuenta de acceso)
- Gestor de Pacientes
- Gestor de Citas (confirmar, completar, cancelar, eliminar)
- Gestor de Secretarias (usuarios, solo administrador)
- Gestor de Administradores (usuarios, solo administrador)
- Gestor del Inicio (edita el contenido del home, solo administrador)

## Roles

| Rol | Acceso |
|-----|--------|
| `administrador` | Todos los módulos |
| `secretaria` | Citas, consultorios, doctores y pacientes |
| `doctor` | Dashboard y solo sus propias citas |

## Estructura

```
├── app/                 # Configuración, conexión y modelos
│   ├── config.php
│   ├── db.php
│   ├── env.php          # Carga de variables desde .env
│   ├── helpers.php
│   └── models/          # User, Consultorio, Doctor, Patient, Appointment, Inicio
├── api/                 # API pública JSON (consultorios, médicos, slots, citas, stats)
├── admin/               # Panel administrativo (AdminLTE)
│   ├── api.php          # API privada (sesión + roles)
│   ├── views/
│   └── assets/js/
├── assets/              # CSS y JS del sitio público
├── views/               # Vistas públicas (home, doctor, consulta)
├── medinest.sql         # Dump de la base de datos (con datos de ejemplo)
└── index.php            # Front controller público
```

## Configuración

Las credenciales se leen de un archivo `.env` en la raíz (no se sube al repo). Copia el ejemplo:

```bash
cp .env.example .env
```

```env
DB_HOST=db
DB_NAME=medinestdb
DB_USER=root
DB_PASS=
```

> Cuando corres la app **sin Docker**, usa `DB_HOST=127.0.0.1` y tu usuario/clave de MySQL local. El dump `medinest.sql` sí va en el repo para poder levantar la base de datos rápido.

## Correr con Docker

Requiere Docker y docker compose. Los archivos de Docker no se suben al repo; si los tienes localmente:

```bash
docker compose up -d --build
```

El dump `medinest.sql` se importa automáticamente la primera vez.

| Servicio            | URL                    |
|---------------------|------------------------|
| Sitio público       | http://localhost:8090/ |
| Panel admin         | http://localhost:8090/admin/ |
| phpMyAdmin          | http://localhost:8091/ |
| MySQL (host)        | localhost:3315         |

## Acceso al panel admin

| Usuario | Rol | Contraseña |
|---------|-----|------------|
| `admin@medinest.com` | administrador | `admin123` |
| `secretaria@medinest.com` | secretaria | `admin123` |
| `laura.jimenez@medinest.com` | doctor | `admin123` |

## Flujo de una cita

1. El paciente entra al home, filtra médicos por consultorio o nombre.
2. Abre el perfil del médico, elige una fecha y se muestran los **horarios disponibles** según la agenda del doctor (`work_start`–`work_end` cada `slot_minutes`), excluyendo las citas ya tomadas.
3. Diligencia sus datos (si el email ya existe, se reutiliza el paciente) y confirma.
4. Recibe un **código de cita** (`CITA-AAAA-XXXX`).
5. Puede consultar el estado de la cita con el código desde el home.
6. En el panel, la secretaria o el administrador confirman la cita; el doctor ve solo las suyas y las marca como completadas.

## API pública

| Endpoint | Método | Descripción |
|----------|--------|-------------|
| `api/consultorios.php` | GET | Lista de consultorios |
| `api/doctors.php?consultorio_id=&search=` | GET | Médicos (filtros opcionales) |
| `api/slots.php?doctor_id=&date=` | GET | Horarios disponibles de un médico en una fecha |
| `api/appointments.php?code=` | GET | Consulta de una cita por código |
| `api/appointments.php` | POST | Crear cita (`doctor_id, date, time, reason, name, email, phone, document, birth_date`) |
| `api/stats.php` | GET | Contadores para el home |

## Base de datos

- `users` — usuarios del panel con rol (`administrador`, `secretaria`, `doctor`)
- `consultorios` — consultorios médicos
- `doctors` — médicos con su agenda (`work_start`, `work_end`, `slot_minutes`) y su usuario opcional
- `patients` — pacientes (email único)
- `appointments` — citas (`code` único, estados: `pendiente`, `confirmada`, `completada`, `cancelada`)
- `inicio` — contenido editable de la página principal (fila única)

Importación manual (sin Docker):

```bash
mysql -u root -p < medinest.sql
```
