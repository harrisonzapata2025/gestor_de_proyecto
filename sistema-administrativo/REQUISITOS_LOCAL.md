# 🖥️ Instalación en Máquina Local

## 📋 **REQUISITOS DEL SISTEMA**

### **Sistema Operativo:**
- ✅ Windows 10/11
- ✅ macOS 10.15+
- ✅ Ubuntu 18.04+
- ✅ CentOS 7+

### **Software Requerido:**

#### **1. PHP 8.1+**
```bash
# Verificar versión de PHP
php --version
```

#### **2. Composer**
```bash
# Verificar Composer
composer --version
```

#### **3. Base de Datos (Opcional)**
- SQLite (incluido con PHP)
- MySQL 5.7+
- PostgreSQL 10+

#### **4. Extensiones PHP Requeridas:**
- mbstring
- xml
- zip
- curl
- sqlite3 (para SQLite)
- pdo_mysql (para MySQL)
- pdo_pgsql (para PostgreSQL)

---

## 🚀 **INSTALACIÓN PASO A PASO**

### **Paso 1: Descargar el Proyecto**

#### **Opción A: Clonar desde Git**
```bash
git clone <url-del-repositorio>
cd sistema-administrativo
```

#### **Opción B: Descargar ZIP**
1. Descargar el archivo ZIP del proyecto
2. Extraer en tu carpeta de proyectos
3. Abrir terminal en la carpeta extraída

### **Paso 2: Instalar Dependencias**
```bash
# Instalar dependencias de PHP
composer install

# Si no tienes Composer instalado:
# Windows: https://getcomposer.org/Composer-Setup.exe
# macOS: brew install composer
# Linux: curl -sS https://getcomposer.org/installer | php && sudo mv composer.phar /usr/local/bin/composer
```

### **Paso 3: Configurar Variables de Entorno**
```bash
# Copiar archivo de configuración
cp .env.example .env

# Generar clave de aplicación
php artisan key:generate
```

### **Paso 4: Configurar Base de Datos**

#### **Opción A: SQLite (Recomendado para desarrollo)**
```bash
# Crear archivo de base de datos
touch database/database.sqlite

# Configurar .env
echo "DB_CONNECTION=sqlite" >> .env
echo "DB_DATABASE=/ruta/completa/a/database/database.sqlite" >> .env
```

#### **Opción B: MySQL**
```bash
# Crear base de datos MySQL
mysql -u root -p
CREATE DATABASE sistema_administrativo;
exit;

# Configurar .env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=sistema_administrativo
DB_USERNAME=root
DB_PASSWORD=tu_password
```

### **Paso 5: Ejecutar Migraciones y Seeders**
```bash
# Ejecutar migraciones
php artisan migrate

# Cargar datos de prueba
php artisan db:seed --class=EmpleadoSeeder
```

### **Paso 6: Configurar Permisos (Linux/macOS)**
```bash
# Dar permisos a directorios
chmod -R 755 storage/
chmod -R 755 bootstrap/cache/
```

### **Paso 7: Iniciar Servidor**
```bash
# Iniciar servidor de desarrollo
php artisan serve

# O con host específico
php artisan serve --host=0.0.0.0 --port=8000
```

---

## 🔧 **INSTALACIÓN POR SISTEMA OPERATIVO**

### **Windows:**

#### **1. Instalar XAMPP/WAMP**
1. Descargar XAMPP: https://www.apachefriends.org/
2. Instalar con PHP 8.1+
3. Iniciar Apache y MySQL

#### **2. Instalar Composer**
1. Descargar: https://getcomposer.org/Composer-Setup.exe
2. Instalar siguiendo el asistente

#### **3. Configurar Proyecto**
```cmd
# En Command Prompt
cd C:\xampp\htdocs\sistema-administrativo
composer install
copy .env.example .env
php artisan key:generate
php artisan migrate
php artisan serve
```

### **macOS:**

#### **1. Instalar Homebrew**
```bash
/bin/bash -c "$(curl -fsSL https://raw.githubusercontent.com/Homebrew/install/HEAD/install.sh)"
```

#### **2. Instalar PHP y Composer**
```bash
brew install php@8.1
brew install composer
```

#### **3. Configurar Proyecto**
```bash
cd ~/Projects/sistema-administrativo
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan serve
```

### **Ubuntu/Debian:**

#### **1. Actualizar Sistema**
```bash
sudo apt update && sudo apt upgrade -y
```

#### **2. Instalar PHP y Extensiones**
```bash
sudo apt install -y php8.1 php8.1-cli php8.1-common php8.1-mysql php8.1-zip php8.1-gd php8.1-mbstring php8.1-curl php8.1-xml php8.1-bcmath php8.1-sqlite3
```

#### **3. Instalar Composer**
```bash
curl -sS https://getcomposer.org/installer | php
sudo mv composer.phar /usr/local/bin/composer
```

#### **4. Configurar Proyecto**
```bash
cd /var/www/sistema-administrativo
composer install
cp .env.example .env
php artisan key:generate
sudo chown -R www-data:www-data storage bootstrap/cache
php artisan migrate
php artisan serve
```

---

## 🎯 **VERIFICACIÓN DE INSTALACIÓN**

### **Paso 1: Verificar Servidor**
```bash
# El servidor debe estar corriendo en:
http://localhost:8000
```

### **Paso 2: Verificar Funcionalidades**
- ✅ Dashboard: http://localhost:8000/dashboard
- ✅ Empleados: http://localhost:8000/empleados
- ✅ Vacaciones: http://localhost:8000/vacaciones

### **Paso 3: Verificar Base de Datos**
```bash
# Verificar empleados cargados
php artisan tinker --execute="echo 'Empleados: ' . App\Models\Empleado::count();"
```

---

## 🐛 **SOLUCIÓN DE PROBLEMAS COMUNES**

### **Error: "Composer not found"**
```bash
# Windows: Reinstalar Composer
# macOS: brew install composer
# Linux: curl -sS https://getcomposer.org/installer | php && sudo mv composer.phar /usr/local/bin/composer
```

### **Error: "PHP extensions missing"**
```bash
# Windows: Habilitar extensiones en php.ini
# macOS: brew install php@8.1
# Linux: sudo apt install php8.1-[extension]
```

### **Error: "Permission denied"**
```bash
# Linux/macOS
sudo chmod -R 755 storage/
sudo chmod -R 755 bootstrap/cache/
```

### **Error: "Database connection failed"**
```bash
# Verificar configuración en .env
# Verificar que la base de datos existe
# Verificar credenciales
```

---

## 📱 **ACCESO AL SISTEMA**

Una vez instalado:

1. **Abrir navegador**
2. **Ir a:** http://localhost:8000
3. **Ver dashboard** con estadísticas
4. **Navegar por módulos**

---

## 🎉 **¡SISTEMA LISTO!**

Después de seguir estos pasos, tendrás el sistema funcionando completamente en tu máquina local.

**URLs disponibles:**
- **Principal:** http://localhost:8000
- **Dashboard:** http://localhost:8000/dashboard
- **Empleados:** http://localhost:8000/empleados
- **Vacaciones:** http://localhost:8000/vacaciones