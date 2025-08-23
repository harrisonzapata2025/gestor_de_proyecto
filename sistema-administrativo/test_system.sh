#!/bin/bash

echo "🧪 PROBANDO SISTEMA ADMINISTRATIVO"
echo "=================================="
echo ""

# Colores para output
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
BLUE='\033[0;34m'
NC='\033[0m' # No Color

# Función para probar una URL
test_url() {
    local url=$1
    local description=$2
    
    echo -n "🔍 Probando $description... "
    
    response=$(curl -s -o /dev/null -w "%{http_code}" "$url")
    
    if [ "$response" = "200" ]; then
        echo -e "${GREEN}✅ OK (HTTP $response)${NC}"
        return 0
    elif [ "$response" = "302" ]; then
        echo -e "${YELLOW}🔄 REDIRECT (HTTP $response)${NC}"
        return 0
    else
        echo -e "${RED}❌ ERROR (HTTP $response)${NC}"
        return 1
    fi
}

# Función para medir tiempo de respuesta
test_performance() {
    local url=$1
    local description=$2
    
    echo -n "⚡ Probando rendimiento de $description... "
    
    start_time=$(date +%s%N)
    curl -s "$url" > /dev/null
    end_time=$(date +%s%N)
    
    duration=$(( (end_time - start_time) / 1000000 ))
    
    if [ $duration -lt 100 ]; then
        echo -e "${GREEN}✅ ${duration}ms (Excelente)${NC}"
    elif [ $duration -lt 500 ]; then
        echo -e "${YELLOW}⚠️  ${duration}ms (Bueno)${NC}"
    else
        echo -e "${RED}🐌 ${duration}ms (Lento)${NC}"
    fi
}

echo -e "${BLUE}📋 VERIFICANDO CONECTIVIDAD${NC}"
echo "----------------------------------------"

# Verificar que el servidor esté corriendo
if pgrep -f "php artisan serve" > /dev/null; then
    echo -e "${GREEN}✅ Servidor Laravel corriendo${NC}"
else
    echo -e "${RED}❌ Servidor Laravel no está corriendo${NC}"
    exit 1
fi

echo ""
echo -e "${BLUE}🌐 PROBANDO RUTAS PRINCIPALES${NC}"
echo "----------------------------------------"

# Probar rutas principales
test_url "http://localhost:8000/" "Página principal (redirección)"
test_url "http://localhost:8000/dashboard" "Dashboard"
test_url "http://localhost:8000/empleados" "Gestión de Personal"
test_url "http://localhost:8000/vacaciones" "Gestión de Vacaciones"
test_url "http://localhost:8000/viaticos" "Gestión de Viáticos"
test_url "http://localhost:8000/votaciones" "Gestión de Votaciones"
test_url "http://localhost:8000/ausencias" "Gestión de Ausencias"

echo ""
echo -e "${BLUE}⚡ PROBANDO RENDIMIENTO${NC}"
echo "----------------------------------------"

# Probar rendimiento
test_performance "http://localhost:8000/dashboard" "Dashboard"
test_performance "http://localhost:8000/empleados" "Empleados"
test_performance "http://localhost:8000/vacaciones" "Vacaciones"

echo ""
echo -e "${BLUE}📊 VERIFICANDO BASE DE DATOS${NC}"
echo "----------------------------------------"

# Verificar base de datos
if [ -f "database/database.sqlite" ]; then
    echo -e "${GREEN}✅ Base de datos SQLite encontrada${NC}"
    
    # Contar empleados
    empleados_count=$(php artisan tinker --execute="echo App\Models\Empleado::count();" 2>/dev/null)
    if [ ! -z "$empleados_count" ]; then
        echo -e "${GREEN}✅ Empleados en BD: $empleados_count${NC}"
    else
        echo -e "${YELLOW}⚠️  No se pudo contar empleados${NC}"
    fi
else
    echo -e "${RED}❌ Base de datos no encontrada${NC}"
fi

echo ""
echo -e "${BLUE}🔧 VERIFICANDO CONFIGURACIÓN${NC}"
echo "----------------------------------------"

# Verificar archivos importantes
if [ -f ".env" ]; then
    echo -e "${GREEN}✅ Archivo .env encontrado${NC}"
else
    echo -e "${RED}❌ Archivo .env no encontrado${NC}"
fi

if [ -f "composer.json" ]; then
    echo -e "${GREEN}✅ Composer.json encontrado${NC}"
else
    echo -e "${RED}❌ Composer.json no encontrado${NC}"
fi

echo ""
echo -e "${BLUE}📱 INSTRUCCIONES DE PRUEBA${NC}"
echo "=================================="
echo ""
echo -e "${YELLOW}🌐 Para acceder al sistema:${NC}"
echo "   Abre tu navegador y ve a: http://localhost:8000"
echo ""
echo -e "${YELLOW}📋 Funcionalidades disponibles:${NC}"
echo "   • Dashboard: http://localhost:8000/dashboard"
echo "   • Personal: http://localhost:8000/empleados"
echo "   • Vacaciones: http://localhost:8000/vacaciones"
echo "   • Viáticos: http://localhost:8000/viaticos"
echo "   • Votaciones: http://localhost:8000/votaciones"
echo "   • Ausencias: http://localhost:8000/ausencias"
echo ""
echo -e "${YELLOW}🧪 Pruebas recomendadas:${NC}"
echo "   1. Crear un nuevo empleado"
echo "   2. Crear una solicitud de vacaciones"
echo "   3. Generar PDF de vacaciones"
echo "   4. Probar búsqueda de empleados"
echo "   5. Verificar dashboard con estadísticas"
echo ""
echo -e "${GREEN}✅ Sistema listo para usar!${NC}"