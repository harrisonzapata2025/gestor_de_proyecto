# 🪟 Instalación en Windows

## 🚀 **INSTALACIÓN RÁPIDA EN WINDOWS**

### **Paso 1: Instalar XAMPP**

1. **Descargar XAMPP:**
   - Ve a: https://www.apachefriends.org/
   - Descarga la versión con PHP 8.1 o superior
   - Instala siguiendo el asistente

2. **Iniciar Servicios:**
   - Abre XAMPP Control Panel
   - Inicia **Apache** y **MySQL** (opcional)
   - Verifica que Apache esté corriendo en puerto 80

### **Paso 2: Instalar Composer**

1. **Descargar Composer:**
   - Ve a: https://getcomposer.org/Composer-Setup.exe
   - Descarga e instala siguiendo el asistente
   - Asegúrate de que detecte PHP de XAMPP

2. **Verificar Instalación:**
   - Abre Command Prompt
   - Ejecuta: `composer --version`

### **Paso 3: Configurar el Proyecto**

1. **Descargar el Proyecto:**
   - Descarga el archivo ZIP del sistema
   - Extrae en: `C:\xampp\htdocs\sistema-administrativo`

2. **Abrir Command Prompt:**
   ```cmd
   cd C:\xampp\htdocs\sistema-administrativo
   ```

3. **Instalar Dependencias:**
   ```cmd
   composer install
   ```

4. **Configurar Variables de Entorno:**
   ```cmd
   copy .env.example .env
   php artisan key:generate
   ```

5. **Configurar Base de Datos SQLite:**
   ```cmd
   echo DB_CONNECTION=sqlite >> .env
   echo DB_DATABASE=C:\xampp\htdocs\sistema-administrativo\database\database.sqlite >> .env
   ```

6. **Crear Base de Datos:**
   ```cmd
   type nul > database\database.sqlite
   ```

7. **Ejecutar Migraciones:**
   ```cmd
   php artisan migrate
   php artisan db:seed --class=EmpleadoSeeder
   ```

### **Paso 4: Iniciar Servidor**

```cmd
php artisan serve
```

### **Paso 5: Acceder al Sistema**

1. **Abrir navegador**
2. **Ir a:** http://localhost:8000
3. **¡Listo!** El sistema estará funcionando

---

## 🔧 **CONFIGURACIÓN ALTERNATIVA CON WAMP**

### **Si prefieres WAMP:**

1. **Instalar WAMP:**
   - Descargar desde: https://www.wampserver.com/
   - Instalar con PHP 8.1+

2. **Configurar Proyecto:**
   ```cmd
   cd C:\wamp64\www\sistema-administrativo
   composer install
   copy .env.example .env
   php artisan key:generate
   php artisan migrate
   php artisan serve
   ```

---

## 🐛 **SOLUCIÓN DE PROBLEMAS COMUNES**

### **Error: "Composer not found"**
```cmd
# Verificar que Composer esté en PATH
echo %PATH%

# Reinstalar Composer si es necesario
# Descargar desde: https://getcomposer.org/Composer-Setup.exe
```

### **Error: "PHP not found"**
```cmd
# Verificar que PHP esté en PATH
php --version

# Si no funciona, agregar PHP al PATH:
# C:\xampp\php
```

### **Error: "Permission denied"**
```cmd
# Ejecutar Command Prompt como Administrador
# O cambiar permisos de carpeta
```

### **Error: "Database connection failed"**
```cmd
# Verificar archivo .env
# Verificar que database.sqlite existe
# Verificar permisos de carpeta database
```

### **Error: "Port 8000 already in use"**
```cmd
# Cambiar puerto
php artisan serve --port=8080

# O matar proceso en puerto 8000
netstat -ano | findstr :8000
taskkill /PID [PID] /F
```

---

## 📱 **ACCESO AL SISTEMA**

### **URLs Disponibles:**
- **Principal:** http://localhost:8000
- **Dashboard:** http://localhost:8000/dashboard
- **Empleados:** http://localhost:8000/empleados
- **Vacaciones:** http://localhost:8000/vacaciones
- **Viáticos:** http://localhost:8000/viaticos
- **Votaciones:** http://localhost:8000/votaciones
- **Ausencias:** http://localhost:8000/ausencias

### **Comandos Útiles:**
```cmd
# Iniciar servidor
php artisan serve

# Ver estado
php artisan route:list

# Limpiar caché
php artisan cache:clear

# Ver logs
type storage\logs\laravel.log
```

---

## 🎯 **VERIFICACIÓN DE INSTALACIÓN**

### **Verificar que todo funcione:**

1. **Servidor corriendo:** http://localhost:8000
2. **Dashboard visible:** Estadísticas y menús
3. **Empleados cargados:** 5 empleados de prueba
4. **Formularios funcionando:** Crear/editar empleados
5. **Vacaciones funcionando:** Crear solicitudes

### **Datos de Prueba Cargados:**
- Cristóbal Castillo - Especialista III
- María González - Coordinador
- Carlos Rodríguez - Especialista II
- Ana Martínez - Analista
- Luis Pérez - Especialista I

---

## 🎉 **¡SISTEMA LISTO!**

Después de seguir estos pasos, tendrás el sistema funcionando completamente en tu máquina Windows.

**Funcionalidades disponibles:**
- ✅ Dashboard con estadísticas
- ✅ Gestión completa de empleados
- ✅ Sistema de vacaciones con PDF
- ✅ Interfaz moderna y responsiva
- ✅ Base de datos SQLite
- ✅ Rendimiento optimizado

---

## 📞 **SOPORTE**

### **Si tienes problemas:**

1. **Verificar XAMPP:** Apache corriendo
2. **Verificar PHP:** `php --version`
3. **Verificar Composer:** `composer --version`
4. **Verificar base de datos:** Archivo `database.sqlite` existe
5. **Verificar permisos:** Carpeta `storage` accesible

### **Comandos de diagnóstico:**
```cmd
# Verificar PHP
php --version

# Verificar Composer
composer --version

# Verificar Laravel
php artisan --version

# Verificar base de datos
php artisan tinker --execute="echo App\Models\Empleado::count();"
```

**¡El sistema está diseñado para funcionar perfectamente en Windows! 🚀**