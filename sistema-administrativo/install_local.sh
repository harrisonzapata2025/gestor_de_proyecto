#!/bin/bash

echo "🚀 INSTALACIÓN DEL SISTEMA ADMINISTRATIVO EN MÁQUINA LOCAL"
echo "=========================================================="
echo ""

# Colores para output
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
BLUE='\033[0;34m'
NC='\033[0m' # No Color

# Función para verificar comando
check_command() {
    if command -v $1 &> /dev/null; then
        echo -e "${GREEN}✅ $1 encontrado${NC}"
        return 0
    else
        echo -e "${RED}❌ $1 no encontrado${NC}"
        return 1
    fi
}

# Función para instalar dependencia
install_dependency() {
    local dependency=$1
    local install_command=$2
    
    echo -e "${YELLOW}📦 Instalando $dependency...${NC}"
    eval $install_command
    if [ $? -eq 0 ]; then
        echo -e "${GREEN}✅ $dependency instalado correctamente${NC}"
    else
        echo -e "${RED}❌ Error instalando $dependency${NC}"
        return 1
    fi
}

echo -e "${BLUE}🔍 VERIFICANDO REQUISITOS DEL SISTEMA${NC}"
echo "----------------------------------------"

# Verificar sistema operativo
echo "Sistema Operativo: $(uname -s)"
echo "Arquitectura: $(uname -m)"
echo ""

# Verificar PHP
if check_command "php"; then
    PHP_VERSION=$(php -r "echo PHP_VERSION;")
    echo "Versión de PHP: $PHP_VERSION"
    
    # Verificar versión mínima
    if php -r "exit(version_compare(PHP_VERSION, '8.1.0', '>=') ? 0 : 1);"; then
        echo -e "${GREEN}✅ Versión de PHP compatible${NC}"
    else
        echo -e "${RED}❌ Se requiere PHP 8.1 o superior${NC}"
        echo -e "${YELLOW}💡 Instalar PHP 8.1:${NC}"
        echo "  Ubuntu/Debian: sudo apt install php8.1"
        echo "  macOS: brew install php@8.1"
        echo "  Windows: Descargar desde https://windows.php.net/"
        exit 1
    fi
else
    echo -e "${RED}❌ PHP no encontrado${NC}"
    echo -e "${YELLOW}💡 Instalar PHP:${NC}"
    echo "  Ubuntu/Debian: sudo apt install php8.1"
    echo "  macOS: brew install php@8.1"
    echo "  Windows: Descargar desde https://windows.php.net/"
    exit 1
fi

# Verificar Composer
if check_command "composer"; then
    COMPOSER_VERSION=$(composer --version | head -1)
    echo "Versión de Composer: $COMPOSER_VERSION"
else
    echo -e "${YELLOW}📦 Instalando Composer...${NC}"
    if [[ "$OSTYPE" == "linux-gnu"* ]]; then
        # Linux
        curl -sS https://getcomposer.org/installer | php
        sudo mv composer.phar /usr/local/bin/composer
    elif [[ "$OSTYPE" == "darwin"* ]]; then
        # macOS
        brew install composer
    else
        echo -e "${RED}❌ No se pudo instalar Composer automáticamente${NC}"
        echo "Descargar manualmente: https://getcomposer.org/download/"
        exit 1
    fi
fi

echo ""
echo -e "${BLUE}📦 INSTALANDO DEPENDENCIAS${NC}"
echo "----------------------------------------"

# Instalar dependencias de Composer
if [ -f "composer.json" ]; then
    echo -e "${YELLOW}📦 Instalando dependencias de PHP...${NC}"
    composer install --no-interaction
    if [ $? -eq 0 ]; then
        echo -e "${GREEN}✅ Dependencias instaladas correctamente${NC}"
    else
        echo -e "${RED}❌ Error instalando dependencias${NC}"
        exit 1
    fi
else
    echo -e "${RED}❌ composer.json no encontrado${NC}"
    exit 1
fi

echo ""
echo -e "${BLUE}⚙️  CONFIGURANDO EL PROYECTO${NC}"
echo "----------------------------------------"

# Configurar archivo .env
if [ ! -f ".env" ]; then
    echo -e "${YELLOW}📝 Configurando archivo .env...${NC}"
    cp .env.example .env
    echo -e "${GREEN}✅ Archivo .env creado${NC}"
else
    echo -e "${GREEN}✅ Archivo .env ya existe${NC}"
fi

# Generar clave de aplicación
echo -e "${YELLOW}🔑 Generando clave de aplicación...${NC}"
php artisan key:generate --no-interaction
if [ $? -eq 0 ]; then
    echo -e "${GREEN}✅ Clave generada correctamente${NC}"
else
    echo -e "${RED}❌ Error generando clave${NC}"
    exit 1
fi

# Configurar base de datos SQLite
echo -e "${YELLOW}🗄️  Configurando base de datos SQLite...${NC}"
if [ ! -f "database/database.sqlite" ]; then
    touch database/database.sqlite
    echo -e "${GREEN}✅ Base de datos SQLite creada${NC}"
else
    echo -e "${GREEN}✅ Base de datos SQLite ya existe${NC}"
fi

# Configurar .env para SQLite
if ! grep -q "DB_CONNECTION=sqlite" .env; then
    echo "DB_CONNECTION=sqlite" >> .env
    echo "DB_DATABASE=$(pwd)/database/database.sqlite" >> .env
    echo -e "${GREEN}✅ Configuración de SQLite agregada${NC}"
fi

echo ""
echo -e "${BLUE}🗄️  CONFIGURANDO BASE DE DATOS${NC}"
echo "----------------------------------------"

# Ejecutar migraciones
echo -e "${YELLOW}📊 Ejecutando migraciones...${NC}"
php artisan migrate --no-interaction
if [ $? -eq 0 ]; then
    echo -e "${GREEN}✅ Migraciones ejecutadas correctamente${NC}"
else
    echo -e "${RED}❌ Error ejecutando migraciones${NC}"
    exit 1
fi

# Cargar datos de prueba
echo -e "${YELLOW}👥 Cargando datos de prueba...${NC}"
php artisan db:seed --class=EmpleadoSeeder --no-interaction
if [ $? -eq 0 ]; then
    echo -e "${GREEN}✅ Datos de prueba cargados${NC}"
else
    echo -e "${YELLOW}⚠️  No se pudieron cargar datos de prueba${NC}"
fi

echo ""
echo -e "${BLUE}🔧 CONFIGURANDO PERMISOS${NC}"
echo "----------------------------------------"

# Configurar permisos (solo en Linux/macOS)
if [[ "$OSTYPE" == "linux-gnu"* ]] || [[ "$OSTYPE" == "darwin"* ]]; then
    echo -e "${YELLOW}🔐 Configurando permisos...${NC}"
    chmod -R 755 storage/
    chmod -R 755 bootstrap/cache/
    echo -e "${GREEN}✅ Permisos configurados${NC}"
fi

echo ""
echo -e "${BLUE}🧹 LIMPIANDO CACHÉ${NC}"
echo "----------------------------------------"

# Limpiar caché
echo -e "${YELLOW}🧹 Limpiando caché...${NC}"
php artisan cache:clear
php artisan config:clear
php artisan view:clear
echo -e "${GREEN}✅ Caché limpiado${NC}"

echo ""
echo -e "${BLUE}🎯 VERIFICACIÓN FINAL${NC}"
echo "----------------------------------------"

# Verificar empleados en base de datos
EMPLEADOS_COUNT=$(php artisan tinker --execute="echo App\Models\Empleado::count();" 2>/dev/null)
if [ ! -z "$EMPLEADOS_COUNT" ]; then
    echo -e "${GREEN}✅ Empleados en BD: $EMPLEADOS_COUNT${NC}"
else
    echo -e "${YELLOW}⚠️  No se pudo verificar empleados${NC}"
fi

echo ""
echo -e "${GREEN}🎉 ¡INSTALACIÓN COMPLETADA EXITOSAMENTE!${NC}"
echo "================================================"
echo ""
echo -e "${BLUE}📱 PARA ACCEDER AL SISTEMA:${NC}"
echo "1. Ejecutar: php artisan serve"
echo "2. Abrir navegador: http://localhost:8000"
echo ""
echo -e "${BLUE}📋 URLs DISPONIBLES:${NC}"
echo "• Dashboard: http://localhost:8000/dashboard"
echo "• Empleados: http://localhost:8000/empleados"
echo "• Vacaciones: http://localhost:8000/vacaciones"
echo "• Viáticos: http://localhost:8000/viaticos"
echo "• Votaciones: http://localhost:8000/votaciones"
echo "• Ausencias: http://localhost:8000/ausencias"
echo ""
echo -e "${BLUE}🛠️  COMANDOS ÚTILES:${NC}"
echo "• Iniciar servidor: php artisan serve"
echo "• Ver estado: ./status.sh"
echo "• Ejecutar pruebas: ./test_system.sh"
echo "• Ver logs: tail -f storage/logs/laravel.log"
echo ""
echo -e "${GREEN}✅ ¡El sistema está listo para usar!${NC}"