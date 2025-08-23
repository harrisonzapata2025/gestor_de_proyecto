# Sistema Administrativo - Coordinación de Apoyo

Sistema robusto de coordinación de apoyo administrativo y procesos tecnológicos desarrollado en Laravel.

## Características Principales

### 📋 Gestión de Personal
- Registro completo de empleados con datos personales y laborales
- Información de cédula, nombres, apellidos, cargo, extensión
- Datos de gerencia y unidad de adscripción
- Control de estado (activo/inactivo)
- Búsqueda y filtrado de empleados

### 🏖️ Gestión de Vacaciones
- Solicitudes de vacaciones con formato oficial
- Cálculo automático de días y montos
- Estados: Pendiente, Aprobada, Rechazada
- Generación de PDF con formato institucional
- Control de períodos vacacionales
- Cálculo de primas y descuentos

### ✈️ Gestión de Viáticos
- Solicitudes de viáticos para viajes
- Control de destinos y fechas
- Aprobación de montos
- Justificación de gastos

### 🗳️ Sistema de Votación
- Votaciones por gerencia y coordinación
- Lista de votantes
- Control de opciones de votación
- Resultados en tiempo real

### 📅 Control de Ausencias
- Registro de permisos, licencias e incapacidades
- Control de fechas y motivos
- Estados de aprobación

## Requisitos del Sistema

- PHP 8.1 o superior
- Composer
- SQLite (incluido) o MySQL/PostgreSQL
- Extensiones PHP: mbstring, xml, zip, curl, sqlite3

## Instalación

1. **Clonar el repositorio**
```bash
git clone <url-del-repositorio>
cd sistema-administrativo
```

2. **Instalar dependencias**
```bash
composer install
```

3. **Configurar el entorno**
```bash
cp .env.example .env
php artisan key:generate
```

4. **Configurar la base de datos**
Editar el archivo `.env`:
```env
DB_CONNECTION=sqlite
DB_DATABASE=/ruta/completa/a/database/database.sqlite
```

5. **Ejecutar migraciones**
```bash
php artisan migrate
```

6. **Ejecutar seeders (datos de prueba)**
```bash
php artisan db:seed --class=EmpleadoSeeder
```

7. **Iniciar el servidor**
```bash
php artisan serve
```

El sistema estará disponible en: `http://localhost:8000`

## Estructura del Proyecto

```
sistema-administrativo/
├── app/
│   ├── Http/Controllers/
│   │   ├── EmpleadoController.php
│   │   ├── VacacionController.php
│   │   ├── ViaticoController.php
│   │   ├── VotacionController.php
│   │   └── AusenciaController.php
│   └── Models/
│       ├── Empleado.php
│       ├── Vacacion.php
│       ├── Viatico.php
│       ├── Votacion.php
│       ├── Ausencia.php
│       ├── OpcionVotacion.php
│       └── VotoEmitido.php
├── database/
│   ├── migrations/
│   └── seeders/
├── resources/
│   └── views/
│       ├── layouts/
│       ├── empleados/
│       ├── vacaciones/
│       ├── viaticos/
│       ├── votaciones/
│       └── ausencias/
└── routes/
    └── web.php
```

## Uso del Sistema

### Dashboard
- Vista general con estadísticas
- Acceso rápido a todas las funcionalidades
- Contadores de solicitudes pendientes

### Gestión de Personal
1. Ir a "Personal" en el menú lateral
2. Ver lista de empleados
3. Crear nuevo empleado con "Nuevo Empleado"
4. Editar o eliminar empleados existentes

### Solicitudes de Vacaciones
1. Ir a "Vacaciones" en el menú lateral
2. Crear nueva solicitud con "Nueva Solicitud"
3. Llenar formulario con datos del empleado y período
4. Generar PDF para impresión
5. Aprobar o rechazar solicitudes

### Viáticos
1. Ir a "Viáticos" en el menú lateral
2. Crear nueva solicitud de viático
3. Especificar destino, fechas y monto
4. Justificar el viaje

### Votaciones
1. Ir a "Votación" en el menú lateral
2. Crear nueva votación
3. Configurar opciones de votación
4. Permitir votación a empleados

### Ausencias
1. Ir a "Ausencias" en el menú lateral
2. Registrar permisos, licencias o incapacidades
3. Controlar fechas y motivos

## Roles y Permisos

El sistema incluye roles de usuario:
- **Especialista**: Acceso básico a módulos
- **Coordinador**: Acceso completo con aprobaciones

## Características Técnicas

- **Framework**: Laravel 12
- **Base de Datos**: SQLite (configurable)
- **Frontend**: Bootstrap 5 + Font Awesome
- **PDF**: DomPDF para generación de documentos
- **Autenticación**: Sistema de roles con Spatie Laravel Permission

## Mantenimiento

### Actualizaciones
```bash
composer update
php artisan migrate
```

### Respaldo de Base de Datos
```bash
cp database/database.sqlite backup_$(date +%Y%m%d).sqlite
```

### Limpieza de Cache
```bash
php artisan cache:clear
php artisan config:clear
php artisan view:clear
```

## Soporte

Para soporte técnico o reportar problemas:
- Crear un issue en el repositorio
- Contactar al equipo de desarrollo

## Licencia

Este proyecto es de uso interno para la Coordinación de Apoyo Administrativo.

---

**Desarrollado con ❤️ usando Laravel**
