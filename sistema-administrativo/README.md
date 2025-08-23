# Sistema de Coordinación de Apoyo Administrativo y Procesos Tecnológicos

Un sistema robusto desarrollado en Laravel para la gestión integral de personal, vacaciones, viáticos, votaciones y ausencias en organizaciones tecnológicas.

## 🚀 Características Principales

### 👥 Gestión de Personal
- Registro completo de datos personales y laborales
- Información de contacto y emergencias
- Historial de empleados con antigüedad
- Búsqueda y filtros avanzados
- Reportes detallados

### 🏖️ Gestión de Vacaciones
- Solicitudes de vacaciones con formato oficial
- Cálculo automático de días hábiles
- Aprobación/rechazo con workflow
- Impresión de formularios oficiales
- Seguimiento de estados

### ✈️ Gestión de Viáticos
- Solicitudes de viáticos para viajes
- Cálculo de montos y gastos
- Aprobación y liquidación
- Reportes de gastos
- Impresión de documentos

### 🗳️ Sistema de Votaciones
- Creación de votaciones por gerencia/coordinación
- Lista de votantes automática
- Votación electrónica segura
- Resultados en tiempo real
- Estadísticas de participación

### ⏰ Control de Ausencias
- Registro de ausencias y permisos
- Justificación de faltas
- Aprobación por coordinadores
- Reportes de asistencia

### 🔐 Sistema de Roles
- **Administrador**: Acceso completo al sistema
- **Coordinador**: Gestión de personal y aprobaciones
- **Especialista**: Solicitudes y consultas propias

## 🛠️ Requisitos del Sistema

- PHP 8.1 o superior
- Composer
- SQLite (incluido) o MySQL/PostgreSQL
- Servidor web (Apache/Nginx) o servidor de desarrollo

## 📦 Instalación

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
   ```bash
   # Para SQLite (recomendado para desarrollo)
   touch database/database.sqlite
   
   # O configurar MySQL/PostgreSQL en .env
   ```

5. **Ejecutar migraciones y seeders**
   ```bash
   php artisan migrate:fresh --seed
   ```

6. **Iniciar el servidor**
   ```bash
   php artisan serve
   ```

## 👤 Usuarios de Prueba

El sistema incluye usuarios de ejemplo con diferentes roles:

### Administrador
- **Email**: admin@empresa.com
- **Password**: password
- **Rol**: Administrador completo

### Coordinadores
- **Email**: ana.gonzalez@empresa.com
- **Password**: password
- **Rol**: Coordinador de Sistemas

- **Email**: carlos.martinez@empresa.com
- **Password**: password
- **Rol**: Coordinador de Infraestructura

### Especialistas
- **Email**: cristobal.castillo@empresa.com
- **Password**: password
- **Rol**: Especialista III

- **Email**: luis.rodriguez@empresa.com
- **Password**: password
- **Rol**: Especialista II

- **Email**: maria.perez@empresa.com
- **Password**: password
- **Rol**: Especialista I

## 📋 Estructura del Proyecto

```
sistema-administrativo/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── PersonalController.php
│   │   │   ├── VacacionController.php
│   │   │   ├── ViaticoController.php
│   │   │   ├── VotacionController.php
│   │   │   └── AusenciaController.php
│   │   └── Middleware/
│   │       └── CheckRole.php
│   └── Models/
│       ├── Personal.php
│       ├── Vacacion.php
│       ├── Viatico.php
│       ├── Votacion.php
│       ├── Votante.php
│       └── Ausencia.php
├── database/
│   ├── migrations/
│   └── seeders/
├── resources/
│   └── views/
│       ├── layouts/
│       ├── personal/
│       ├── vacaciones/
│       ├── viaticos/
│       ├── votaciones/
│       └── ausencias/
└── routes/
    └── web.php
```

## 🔧 Configuración Avanzada

### Personalización de Roles
Los roles se definen en el modelo `User.php` y se pueden personalizar según las necesidades de la organización.

### Configuración de Base de Datos
Para producción, se recomienda usar MySQL o PostgreSQL. Configurar en el archivo `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=sistema_administrativo
DB_USERNAME=usuario
DB_PASSWORD=password
```

### Configuración de Email
Para notificaciones por email, configurar en `.env`:

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=tu-email@gmail.com
MAIL_PASSWORD=tu-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=tu-email@gmail.com
MAIL_FROM_NAME="${APP_NAME}"
```

## 📊 Funcionalidades por Módulo

### Personal
- ✅ CRUD completo de empleados
- ✅ Búsqueda y filtros
- ✅ Reportes detallados
- ✅ Gestión de datos personales y laborales
- ✅ Historial de empleados

### Vacaciones
- ✅ Solicitudes con formato oficial
- ✅ Cálculo automático de días
- ✅ Workflow de aprobación
- ✅ Impresión de formularios
- ✅ Seguimiento de estados

### Viáticos
- ✅ Solicitudes de viajes
- ✅ Cálculo de gastos
- ✅ Aprobación y liquidación
- ✅ Reportes financieros
- ✅ Impresión de documentos

### Votaciones
- ✅ Creación de votaciones
- ✅ Lista de votantes
- ✅ Votación electrónica
- ✅ Resultados en tiempo real
- ✅ Estadísticas de participación

### Ausencias
- ✅ Registro de faltas
- ✅ Justificación de ausencias
- ✅ Aprobación por coordinadores
- ✅ Reportes de asistencia
- ✅ Control de permisos

## 🚀 Despliegue en Producción

1. **Configurar el servidor web**
   ```bash
   # Apache
   sudo a2enmod rewrite
   sudo systemctl restart apache2
   
   # Nginx
   # Configurar el archivo de configuración
   ```

2. **Optimizar Laravel**
   ```bash
   php artisan config:cache
   php artisan route:cache
   php artisan view:cache
   ```

3. **Configurar cron jobs**
   ```bash
   # Agregar al crontab
   * * * * * cd /path/to/project && php artisan schedule:run >> /dev/null 2>&1
   ```

4. **Configurar permisos**
   ```bash
   sudo chown -R www-data:www-data /path/to/project
   sudo chmod -R 755 /path/to/project
   sudo chmod -R 775 /path/to/project/storage
   sudo chmod -R 775 /path/to/project/bootstrap/cache
   ```

## 🔒 Seguridad

- Autenticación con roles y permisos
- Validación de datos en frontend y backend
- Protección CSRF en formularios
- Sanitización de inputs
- Logs de auditoría
- Contraseñas hasheadas

## 📈 Reportes y Estadísticas

El sistema incluye reportes detallados para:
- Personal por gerencia y cargo
- Vacaciones por período y estado
- Viáticos por destino y monto
- Votaciones con participación
- Ausencias por tipo y justificación

## 🤝 Contribución

1. Fork el proyecto
2. Crear una rama para tu feature (`git checkout -b feature/AmazingFeature`)
3. Commit tus cambios (`git commit -m 'Add some AmazingFeature'`)
4. Push a la rama (`git push origin feature/AmazingFeature`)
5. Abrir un Pull Request

## 📝 Licencia

Este proyecto está bajo la Licencia MIT. Ver el archivo `LICENSE` para más detalles.

## 📞 Soporte

Para soporte técnico o consultas:
- Email: soporte@empresa.com
- Teléfono: +58 212-555-0000
- Documentación: [Wiki del proyecto]

---

**Desarrollado con ❤️ usando Laravel**
