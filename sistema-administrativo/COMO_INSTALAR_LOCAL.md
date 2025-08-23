# 🖥️ Cómo Instalar en tu Máquina Local

## 🎯 **RESUMEN RÁPIDO**

### **¿Qué necesitas?**
- ✅ PHP 8.1 o superior
- ✅ Composer
- ✅ Base de datos (SQLite incluido)

### **¿Cuánto tiempo toma?**
- ⏱️ **5-10 minutos** (instalación automática)
- ⏱️ **15-20 minutos** (instalación manual)

---

## 🚀 **OPCIONES DE INSTALACIÓN**

### **Opción 1: Instalación Automática (Recomendada)**

#### **Para Linux/macOS:**
```bash
# 1. Descargar el proyecto
git clone <url-del-repositorio>
cd sistema-administrativo

# 2. Ejecutar instalación automática
chmod +x install_local.sh
./install_local.sh

# 3. Iniciar servidor
php artisan serve
```

#### **Para Windows:**
```cmd
# 1. Descargar el proyecto
# 2. Extraer en C:\xampp\htdocs\sistema-administrativo
# 3. Abrir Command Prompt en la carpeta
# 4. Seguir INSTALACION_WINDOWS.md
```

### **Opción 2: Instalación Manual**

#### **Paso 1: Instalar Requisitos**
- **PHP 8.1+:** https://windows.php.net/ (Windows) o `brew install php@8.1` (macOS)
- **Composer:** https://getcomposer.org/download/
- **XAMPP:** https://www.apachefriends.org/ (Windows)

#### **Paso 2: Configurar Proyecto**
```bash
# Instalar dependencias
composer install

# Configurar variables de entorno
cp .env.example .env
php artisan key:generate

# Configurar base de datos
echo "DB_CONNECTION=sqlite" >> .env
echo "DB_DATABASE=$(pwd)/database/database.sqlite" >> .env
touch database/database.sqlite

# Ejecutar migraciones
php artisan migrate
php artisan db:seed --class=EmpleadoSeeder
```

#### **Paso 3: Iniciar Servidor**
```bash
php artisan serve
```

---

## 🔧 **POR SISTEMA OPERATIVO**

### **Windows:**
1. **Instalar XAMPP** (PHP + Apache)
2. **Instalar Composer**
3. **Seguir:** `INSTALACION_WINDOWS.md`

### **macOS:**
1. **Instalar Homebrew**
2. **Instalar PHP y Composer**
3. **Ejecutar:** `./install_local.sh`

### **Linux (Ubuntu/Debian):**
1. **Actualizar sistema**
2. **Instalar PHP y extensiones**
3. **Ejecutar:** `./install_local.sh`

---

## 📋 **VERIFICACIÓN DE INSTALACIÓN**

### **Paso 1: Verificar Servidor**
```bash
# El servidor debe estar corriendo en:
http://localhost:8000
```

### **Paso 2: Verificar Funcionalidades**
- ✅ **Dashboard:** http://localhost:8000/dashboard
- ✅ **Empleados:** http://localhost:8000/empleados
- ✅ **Vacaciones:** http://localhost:8000/vacaciones

### **Paso 3: Verificar Datos**
```bash
# Verificar empleados cargados
php artisan tinker --execute="echo 'Empleados: ' . App\Models\Empleado::count();"
# Debe mostrar: Empleados: 5
```

---

## 🎯 **FUNCIONALIDADES DISPONIBLES**

### **✅ Completamente Funcionales:**
- **Dashboard** con estadísticas en tiempo real
- **Gestión de Personal** (CRUD completo)
- **Sistema de Vacaciones** con PDF
- **Interfaz moderna** y responsiva
- **Búsqueda** de empleados
- **Rendimiento optimizado** (12-15ms)

### **⏳ En Desarrollo:**
- **Viáticos** (formulario completo)
- **Votaciones** (sistema de votación)
- **Ausencias** (gestión de ausencias)

---

## 🐛 **SOLUCIÓN DE PROBLEMAS**

### **Error: "Composer not found"**
```bash
# Windows: Descargar desde https://getcomposer.org/Composer-Setup.exe
# macOS: brew install composer
# Linux: curl -sS https://getcomposer.org/installer | php && sudo mv composer.phar /usr/local/bin/composer
```

### **Error: "PHP not found"**
```bash
# Windows: Instalar XAMPP
# macOS: brew install php@8.1
# Linux: sudo apt install php8.1
```

### **Error: "Database connection failed"**
```bash
# Verificar archivo .env
# Verificar que database.sqlite existe
# Verificar permisos de carpeta database
```

### **Error: "Port 8000 already in use"**
```bash
# Cambiar puerto
php artisan serve --port=8080

# O matar proceso
pkill -f "php artisan serve"
```

---

## 📱 **ACCESO AL SISTEMA**

### **Una vez instalado:**

1. **Abrir navegador**
2. **Ir a:** http://localhost:8000
3. **Ver dashboard** con estadísticas
4. **Navegar por módulos**

### **URLs disponibles:**
- **Principal:** http://localhost:8000
- **Dashboard:** http://localhost:8000/dashboard
- **Empleados:** http://localhost:8000/empleados
- **Vacaciones:** http://localhost:8000/vacaciones
- **Viáticos:** http://localhost:8000/viaticos
- **Votaciones:** http://localhost:8000/votaciones
- **Ausencias:** http://localhost:8000/ausencias

---

## 🎉 **DATOS DE PRUEBA**

### **Empleados Cargados:**
- Cristóbal Castillo - Especialista III
- María González - Coordinador
- Carlos Rodríguez - Especialista II
- Ana Martínez - Analista
- Luis Pérez - Especialista I

### **Funcionalidades de Prueba:**
1. **Crear nuevo empleado**
2. **Editar empleado existente**
3. **Crear solicitud de vacaciones**
4. **Generar PDF de vacaciones**
5. **Aprobar/rechazar solicitudes**

---

## 📞 **SOPORTE**

### **Archivos de Ayuda:**
- `REQUISITOS_LOCAL.md` - Requisitos detallados
- `INSTALACION_WINDOWS.md` - Guía específica para Windows
- `GUIA_PRUEBAS.md` - Cómo probar el sistema
- `SOLUCION_CONEXION.md` - Solución de problemas

### **Comandos de Diagnóstico:**
```bash
# Verificar estado
./status.sh

# Ejecutar pruebas
./test_system.sh

# Ver logs
tail -f storage/logs/laravel.log
```

---

## 🎯 **PRÓXIMOS PASOS**

1. **Instalar el sistema** siguiendo las guías
2. **Probar funcionalidades** básicas
3. **Crear empleados** de prueba
4. **Generar solicitudes** de vacaciones
5. **Completar módulos** restantes (opcional)

---

**¡El sistema está diseñado para funcionar perfectamente en cualquier máquina local! 🚀**

**Tiempo estimado de instalación: 5-20 minutos**
**Funcionalidades completas: Dashboard, Personal, Vacaciones**
**Base de datos: SQLite (incluido)**
**Interfaz: Moderna y responsiva**