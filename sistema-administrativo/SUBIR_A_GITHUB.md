# 📤 Subir Proyecto a GitHub

## 🚀 **PASOS PARA CREAR REPOSITORIO**

### **Paso 1: Crear Repositorio en GitHub**

1. **Ir a GitHub:** https://github.com
2. **Click en "New repository"**
3. **Configurar:**
   - **Repository name:** `sistema-administrativo`
   - **Description:** Sistema de Coordinación de Apoyo Administrativo y Procesos Tecnológicos
   - **Visibility:** Public o Private
   - **NO marcar:** "Add a README file"
   - **NO marcar:** "Add .gitignore"
   - **NO marcar:** "Choose a license"

4. **Click "Create repository"**

### **Paso 2: Subir Proyecto desde tu Máquina Local**

```bash
# 1. Inicializar Git en el proyecto
git init

# 2. Agregar todos los archivos
git add .

# 3. Hacer primer commit
git commit -m "Sistema administrativo completo - Laravel 12"

# 4. Agregar repositorio remoto (reemplaza USERNAME con tu usuario)
git remote add origin https://github.com/USERNAME/sistema-administrativo.git

# 5. Subir al repositorio
git branch -M main
git push -u origin main
```

### **Paso 3: Clonar en Otra Máquina**

```bash
# Una vez subido, puedes clonar en cualquier máquina:
git clone https://github.com/USERNAME/sistema-administrativo.git
cd sistema-administrativo
```

---

## 📦 **OPCIÓN ALTERNATIVA: Descargar ZIP**

### **Si no quieres usar Git:**

1. **Crear carpeta:** `sistema-administrativo`
2. **Copiar todos los archivos** del proyecto a esa carpeta
3. **Comprimir** la carpeta en formato ZIP
4. **Descargar** el ZIP en tu máquina local
5. **Extraer** en tu carpeta de proyectos

---

## 🔧 **CONFIGURACIÓN DESPUÉS DE DESCARGAR**

### **Una vez que tengas el proyecto en tu máquina:**

```bash
# 1. Entrar al directorio
cd sistema-administrativo

# 2. Instalar dependencias
composer install

# 3. Configurar variables de entorno
cp .env.example .env
php artisan key:generate

# 4. Configurar base de datos
echo "DB_CONNECTION=sqlite" >> .env
echo "DB_DATABASE=$(pwd)/database/database.sqlite" >> .env
touch database/database.sqlite

# 5. Ejecutar migraciones
php artisan migrate
php artisan db:seed --class=EmpleadoSeeder

# 6. Iniciar servidor
php artisan serve
```

---

## 📋 **ARCHIVOS IMPORTANTES INCLUIDOS**

### **Documentación:**
- `README.md` - Descripción del proyecto
- `COMO_INSTALAR_LOCAL.md` - Guía de instalación
- `INSTALACION_WINDOWS.md` - Instalación en Windows
- `REQUISITOS_LOCAL.md` - Requisitos del sistema
- `GUIA_PRUEBAS.md` - Cómo probar el sistema

### **Scripts de Instalación:**
- `install_local.sh` - Instalación automática
- `start_server.sh` - Iniciar servidor
- `status.sh` - Verificar estado
- `test_system.sh` - Probar sistema

### **Código del Sistema:**
- `app/` - Lógica de la aplicación
- `database/` - Migraciones y seeders
- `resources/views/` - Vistas del sistema
- `routes/` - Rutas de la aplicación
- `composer.json` - Dependencias de PHP

---

## 🎯 **VERIFICACIÓN DE INSTALACIÓN**

### **Después de instalar:**

```bash
# Verificar que todo funcione
./status.sh

# Probar sistema
./test_system.sh

# Acceder al sistema
# http://localhost:8000
```

---

## 📞 **SOPORTE**

### **Si tienes problemas:**

1. **Verificar requisitos:** `REQUISITOS_LOCAL.md`
2. **Seguir guía de instalación:** `COMO_INSTALAR_LOCAL.md`
3. **Para Windows:** `INSTALACION_WINDOWS.md`
4. **Probar sistema:** `GUIA_PRUEBAS.md`

---

**¡Una vez subido a GitHub, podrás clonar el proyecto en cualquier máquina! 🚀**