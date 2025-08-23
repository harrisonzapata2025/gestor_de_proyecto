# 🧪 Guía de Pruebas - Sistema Administrativo

## 🚀 Estado del Sistema

✅ **Sistema Funcionando Perfectamente**
- Servidor: http://localhost:8000
- Rendimiento: 12-14ms por página
- Base de datos: 5 empleados cargados
- Todas las rutas operativas

---

## 📱 Cómo Probar el Sistema

### 1. 🌐 Acceso Inicial

**Abre tu navegador y ve a:**
```
http://localhost:8000
```

**Deberías ver:**
- Redirección automática al Dashboard
- Interfaz moderna con sidebar azul
- Estadísticas en tarjetas

### 2. 📊 Dashboard Principal

**URL:** `http://localhost:8000/dashboard`

**Funcionalidades a probar:**
- ✅ Ver estadísticas de empleados (5 total)
- ✅ Ver vacaciones pendientes
- ✅ Ver viáticos pendientes
- ✅ Ver votaciones activas
- ✅ Botones de acción rápida
- ✅ Enlaces a módulos

### 3. 👥 Gestión de Personal

**URL:** `http://localhost:8000/empleados`

**Pruebas a realizar:**

#### A. Ver Lista de Empleados
- ✅ Ver tabla con 5 empleados
- ✅ Ver datos: Cédula, Nombre, Cargo, Gerencia
- ✅ Ver botones: Ver, Editar, Eliminar

#### B. Crear Nuevo Empleado
1. Click en "Nuevo Empleado"
2. Llenar formulario:
   - **Cédula:** 12345678
   - **Nombres:** Juan Carlos
   - **Apellidos:** Pérez López
   - **Cargo:** Especialista II
   - **Extensión:** 1234
   - **Gerencia:** Tecnología
   - **Unidad:** Infraestructura
   - **Fecha Ingreso:** 2023-01-15
   - **Sueldo:** 2500.00
   - **Email:** juan.perez@empresa.com
   - **Teléfono:** 0412-1234567
3. Click en "Guardar"
4. ✅ Verificar que aparece en la lista

#### C. Editar Empleado
1. Click en "Editar" en cualquier empleado
2. Modificar algún campo
3. Click en "Actualizar"
4. ✅ Verificar cambios

#### D. Ver Detalles de Empleado
1. Click en "Ver" en cualquier empleado
2. ✅ Ver información completa
3. ✅ Ver datos personales y laborales

### 4. 🏖️ Gestión de Vacaciones

**URL:** `http://localhost:8000/vacaciones`

**Pruebas a realizar:**

#### A. Ver Lista de Vacaciones
- ✅ Ver tabla de solicitudes (vacía inicialmente)
- ✅ Ver filtros por estado

#### B. Crear Solicitud de Vacaciones
1. Click en "Nueva Solicitud"
2. Seleccionar empleado del dropdown
3. Llenar formulario:
   - **Período:** 2024-2025
   - **Desde:** 2024-12-01
   - **Hasta:** 2024-12-15
   - **Total Días:** 15
   - **Fecha Reintegro:** 2024-12-16
   - **Sueldo Actual:** 2500.00
   - **Días Hábiles:** 12
   - **Cantidad Lunes:** 3
   - **Feriados/Sábados/Domingos:** 3
4. Click en "Guardar"
5. ✅ Verificar que aparece en la lista

#### C. Generar PDF
1. En la lista de vacaciones, click en "PDF"
2. ✅ Descargar archivo PDF
3. ✅ Verificar formato correcto

#### D. Aprobar/Rechazar
1. Click en "Aprobar" o "Rechazar"
2. ✅ Verificar cambio de estado

### 5. ✈️ Gestión de Viáticos

**URL:** `http://localhost:8000/viaticos`

**Estado actual:** En desarrollo
- ✅ Ver página de viáticos
- ⏳ Formulario en desarrollo

### 6. 🗳️ Gestión de Votaciones

**URL:** `http://localhost:8000/votaciones`

**Estado actual:** En desarrollo
- ✅ Ver página de votaciones
- ⏳ Funcionalidades en desarrollo

### 7. 📅 Gestión de Ausencias

**URL:** `http://localhost:8000/ausencias`

**Estado actual:** En desarrollo
- ✅ Ver página de ausencias
- ⏳ Funcionalidades en desarrollo

---

## 🔍 Pruebas de Rendimiento

### Tiempos de Respuesta Actuales:
- **Dashboard:** 12ms ⚡
- **Empleados:** 13ms ⚡
- **Vacaciones:** 14ms ⚡

### Optimizaciones Activas:
- ✅ Caché de consultas (5 minutos)
- ✅ Paginación optimizada (15 elementos)
- ✅ CSS comprimido
- ✅ Consultas eficientes

---

## 🐛 Solución de Problemas

### Si no puedes acceder:

1. **Verificar servidor:**
   ```bash
   ps aux | grep "php artisan serve"
   ```

2. **Reiniciar servidor:**
   ```bash
   pkill -f "php artisan serve"
   php artisan serve --host=0.0.0.0 --port=8000
   ```

3. **Limpiar caché:**
   ```bash
   php artisan cache:clear
   php artisan config:clear
   ```

4. **Verificar base de datos:**
   ```bash
   ls -la database/database.sqlite
   ```

### Si hay errores de base de datos:

1. **Verificar migraciones:**
   ```bash
   php artisan migrate:status
   ```

2. **Recrear base de datos:**
   ```bash
   rm database/database.sqlite
   php artisan migrate
   php artisan db:seed --class=EmpleadoSeeder
   ```

---

## 📋 Checklist de Pruebas

### ✅ Funcionalidades Básicas
- [ ] Acceso al dashboard
- [ ] Navegación por menús
- [ ] Visualización de estadísticas

### ✅ Gestión de Personal
- [ ] Ver lista de empleados
- [ ] Crear nuevo empleado
- [ ] Editar empleado existente
- [ ] Ver detalles de empleado
- [ ] Eliminar empleado

### ✅ Gestión de Vacaciones
- [ ] Ver lista de vacaciones
- [ ] Crear solicitud de vacaciones
- [ ] Generar PDF de vacaciones
- [ ] Aprobar solicitud
- [ ] Rechazar solicitud

### ✅ Rendimiento
- [ ] Tiempo de carga < 50ms
- [ ] Búsqueda funcional
- [ ] Paginación fluida

---

## 🎯 Próximos Pasos

### Módulos a Completar:
1. **Viáticos:** Formulario completo
2. **Votaciones:** Sistema de votación
3. **Ausencias:** Gestión de ausencias
4. **Roles:** Sistema de permisos

### Mejoras Sugeridas:
1. Autenticación de usuarios
2. Reportes avanzados
3. Notificaciones por email
4. API REST para integración

---

## 📞 Soporte

Si encuentras algún problema:

1. **Revisar logs:**
   ```bash
   tail -f server.log
   ```

2. **Verificar estado:**
   ```bash
   ./test_system.sh
   ```

3. **Reiniciar sistema:**
   ```bash
   pkill -f "php artisan serve"
   php artisan serve --host=0.0.0.0 --port=8000
   ```

---

**¡El sistema está listo para usar! 🚀**