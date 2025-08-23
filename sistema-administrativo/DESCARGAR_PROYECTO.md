# 📥 Cómo Descargar el Proyecto

## 🎯 **OPCIONES DISPONIBLES**

### **Opción 1: Archivo Comprimido (Más Fácil)**
- ✅ **Archivo creado:** `sistema-administrativo.tar.gz` (27MB)
- ✅ **Contiene:** Todo el proyecto completo
- ✅ **Ventaja:** Descarga directa, sin Git

### **Opción 2: Subir a GitHub (Recomendado)**
- ✅ **Ventaja:** Control de versiones
- ✅ **Ventaja:** Fácil actualización
- ✅ **Ventaja:** Colaboración

---

## 📦 **OPCIÓN 1: DESCARGAR ARCHIVO COMPRIMIDO**

### **Paso 1: Descargar el Archivo**
- **Archivo:** `sistema-administrativo.tar.gz`
- **Tamaño:** 27MB
- **Contenido:** Proyecto completo con documentación

### **Paso 2: Extraer en tu Máquina Local**
```bash
# Linux/macOS
tar -xzf sistema-administrativo.tar.gz

# Windows
# Usar WinRAR, 7-Zip o similar para extraer
```

### **Paso 3: Instalar el Sistema**
```bash
# Entrar al directorio
cd sistema-administrativo

# Instalación automática (Linux/macOS)
chmod +x install_local.sh
./install_local.sh

# O instalación manual
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan serve
```

---

## 🚀 **OPCIÓN 2: SUBIR A GITHUB**

### **Paso 1: Crear Repositorio en GitHub**
1. **Ir a:** https://github.com
2. **Click:** "New repository"
3. **Nombre:** `sistema-administrativo`
4. **Descripción:** Sistema de Coordinación de Apoyo Administrativo
5. **Click:** "Create repository"

### **Paso 2: Subir Proyecto**
```bash
# En tu máquina local, después de extraer el archivo:
cd sistema-administrativo

# Inicializar Git
git init
git add .
git commit -m "Sistema administrativo completo - Laravel 12"

# Conectar con GitHub (reemplaza USERNAME)
git remote add origin https://github.com/USERNAME/sistema-administrativo.git
git branch -M main
git push -u origin main
```

### **Paso 3: Clonar en Otra Máquina**
```bash
# Ahora puedes clonar desde cualquier máquina:
git clone https://github.com/USERNAME/sistema-administrativo.git
cd sistema-administrativo
```

---

## 🔧 **INSTALACIÓN DESPUÉS DE DESCARGAR**

### **Requisitos Previos:**
- ✅ PHP 8.1 o superior
- ✅ Composer
- ✅ Base de datos (SQLite incluido)

### **Instalación Rápida:**
```bash
# 1. Entrar al directorio
cd sistema-administrativo

# 2. Instalación automática
./install_local.sh

# 3. Iniciar servidor
php artisan serve
```

### **Instalación Manual:**
```bash
# 1. Instalar dependencias
composer install

# 2. Configurar variables de entorno
cp .env.example .env
php artisan key:generate

# 3. Configurar base de datos
echo "DB_CONNECTION=sqlite" >> .env
echo "DB_DATABASE=$(pwd)/database/database.sqlite" >> .env
touch database/database.sqlite

# 4. Ejecutar migraciones
php artisan migrate
php artisan db:seed --class=EmpleadoSeeder

# 5. Iniciar servidor
php artisan serve
```

---

## 📋 **CONTENIDO DEL PROYECTO**

### **📁 Estructura del Proyecto:**
```
sistema-administrativo/
├── app/                    # Lógica de la aplicación
├── database/              # Migraciones y seeders
├── resources/views/       # Vistas del sistema
├── routes/               # Rutas de la aplicación
├── public/               # Archivos públicos
├── storage/              # Archivos de almacenamiento
├── vendor/               # Dependencias de Composer
├── composer.json         # Configuración de dependencias
├── .env.example          # Variables de entorno de ejemplo
├── README.md             # Documentación principal
├── install_local.sh      # Script de instalación automática
├── start_server.sh       # Script para iniciar servidor
├── status.sh             # Script para verificar estado
├── test_system.sh        # Script para probar sistema
└── *.md                  # Documentación completa
```

### **📚 Documentación Incluida:**
- `README.md` - Descripción del proyecto
- `COMO_INSTALAR_LOCAL.md` - Guía de instalación
- `INSTALACION_WINDOWS.md` - Instalación en Windows
- `REQUISITOS_LOCAL.md` - Requisitos del sistema
- `GUIA_PRUEBAS.md` - Cómo probar el sistema
- `SOLUCION_CONEXION.md` - Solución de problemas
- `SUBIR_A_GITHUB.md` - Cómo subir a GitHub

---

## 🎯 **VERIFICACIÓN DE INSTALACIÓN**

### **Después de instalar:**
```bash
# Verificar estado
./status.sh

# Probar sistema
./test_system.sh

# Acceder al sistema
# http://localhost:8000
```

### **URLs Disponibles:**
- **Principal:** http://localhost:8000
- **Dashboard:** http://localhost:8000/dashboard
- **Empleados:** http://localhost:8000/empleados
- **Vacaciones:** http://localhost:8000/vacaciones

---

## 🎉 **FUNCIONALIDADES INCLUIDAS**

### **✅ Completamente Funcionales:**
- **Dashboard** con estadísticas en tiempo real
- **Gestión de Personal** (CRUD completo)
- **Sistema de Vacaciones** con PDF
- **Interfaz moderna** y responsiva
- **Base de datos SQLite** (incluida)
- **5 empleados de prueba** cargados
- **Rendimiento optimizado** (12-15ms)

### **📊 Datos de Prueba:**
- Cristóbal Castillo - Especialista III
- María González - Coordinador
- Carlos Rodríguez - Especialista II
- Ana Martínez - Analista
- Luis Pérez - Especialista I

---

## 🐛 **SOLUCIÓN DE PROBLEMAS**

### **Error: "Composer not found"**
```bash
# Windows: https://getcomposer.org/Composer-Setup.exe
# macOS: brew install composer
# Linux: curl -sS https://getcomposer.org/installer | php && sudo mv composer.phar /usr/local/bin/composer
```

### **Error: "PHP not found"**
```bash
# Windows: Instalar XAMPP
# macOS: brew install php@8.1
# Linux: sudo apt install php8.1
```

### **Error: "Permission denied"**
```bash
# Linux/macOS
chmod -R 755 storage/
chmod -R 755 bootstrap/cache/
```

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

**¡El proyecto está completo y listo para instalar en tu máquina local! 🚀**

**Tiempo estimado de instalación: 5-20 minutos**
**Funcionalidades completas: Dashboard, Personal, Vacaciones**
**Base de datos: SQLite (incluido)**
**Interfaz: Moderna y responsiva**