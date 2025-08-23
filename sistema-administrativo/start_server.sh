#!/bin/bash

echo "🚀 INICIANDO SERVIDOR LARAVEL"
echo "=============================="

# Detener cualquier proceso anterior
echo "🛑 Deteniendo procesos anteriores..."
pkill -f "php artisan serve" 2>/dev/null
sleep 2

# Verificar que no hay procesos en el puerto
echo "🔍 Verificando puerto 8000..."
if lsof -i :8000 >/dev/null 2>&1; then
    echo "❌ Puerto 8000 ocupado. Intentando liberar..."
    sudo fuser -k 8000/tcp 2>/dev/null
    sleep 2
fi

# Limpiar caché
echo "🧹 Limpiando caché..."
php artisan cache:clear
php artisan config:clear
php artisan view:clear

# Verificar base de datos
echo "📊 Verificando base de datos..."
if [ ! -f "database/database.sqlite" ]; then
    echo "⚠️  Base de datos no encontrada. Creando..."
    touch database/database.sqlite
    php artisan migrate
    php artisan db:seed --class=EmpleadoSeeder
fi

# Iniciar servidor
echo "🌐 Iniciando servidor..."
echo "   URL: http://localhost:8000"
echo "   Host: 0.0.0.0"
echo "   Puerto: 8000"
echo ""
echo "📋 Para acceder desde el navegador:"
echo "   1. Abre tu navegador"
echo "   2. Ve a: http://localhost:8000"
echo "   3. Si no funciona, prueba: http://127.0.0.1:8000"
echo ""
echo "🔄 Si estás en un entorno remoto, usa el puerto expuesto"
echo ""

# Iniciar servidor en background
nohup php artisan serve --host=0.0.0.0 --port=8000 > server.log 2>&1 &

# Esperar a que el servidor inicie
echo "⏳ Esperando que el servidor inicie..."
sleep 5

# Verificar que el servidor esté funcionando
if curl -s http://localhost:8000/ >/dev/null 2>&1; then
    echo "✅ Servidor iniciado correctamente!"
    echo "📊 Estado: http://localhost:8000/dashboard"
    echo "👥 Empleados: http://localhost:8000/empleados"
    echo "🏖️  Vacaciones: http://localhost:8000/vacaciones"
    echo ""
    echo "📝 Logs del servidor: tail -f server.log"
    echo "🛑 Para detener: pkill -f 'php artisan serve'"
else
    echo "❌ Error al iniciar el servidor"
    echo "📝 Revisar logs: cat server.log"
    exit 1
fi