#!/bin/bash

echo "🔍 ESTADO DEL SISTEMA ADMINISTRATIVO"
echo "===================================="

# Verificar servidor
if pgrep -f "php artisan serve" > /dev/null; then
    echo "✅ Servidor: CORRIENDO en http://localhost:8000"
else
    echo "❌ Servidor: DETENIDO"
    echo "   Para iniciar: php artisan serve --host=0.0.0.0 --port=8000"
    exit 1
fi

# Verificar conectividad
if curl -s http://localhost:8000/ > /dev/null; then
    echo "✅ Conectividad: OK"
else
    echo "❌ Conectividad: ERROR"
    exit 1
fi

# Verificar base de datos
if [ -f "database/database.sqlite" ]; then
    echo "✅ Base de datos: OK"
    empleados=$(php artisan tinker --execute="echo App\Models\Empleado::count();" 2>/dev/null)
    echo "   📊 Empleados: $empleados"
else
    echo "❌ Base de datos: NO ENCONTRADA"
fi

echo ""
echo "🌐 URLs DISPONIBLES:"
echo "   • Principal: http://localhost:8000"
echo "   • Dashboard: http://localhost:8000/dashboard"
echo "   • Empleados: http://localhost:8000/empleados"
echo "   • Vacaciones: http://localhost:8000/vacaciones"
echo "   • Viáticos: http://localhost:8000/viaticos"
echo "   • Votaciones: http://localhost:8000/votaciones"
echo "   • Ausencias: http://localhost:8000/ausencias"

echo ""
echo "📋 PRUEBAS RÁPIDAS:"
echo "   • ./test_system.sh (prueba completa)"
echo "   • ./GUIA_PRUEBAS.md (guía detallada)"

echo ""
echo "✅ Sistema listo para usar!"