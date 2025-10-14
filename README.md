# 🏠 Actividad 20 - Listados y Filtrados Dinámicos

## 📋 Descripción del Proyecto

Sistema web dinámico desarrollado en PHP y MySQL para la gestión y visualización de viviendas de una inmobiliaria. Implementa listados básicos, paginación y filtros dinámicos con carga AJAX.

## 🎯 Objetivos

- Comprender la conexión entre PHP y MySQL
- Implementar listados dinámicos con consultas SQL
- Aplicar paginación utilizando LIMIT y parámetros
- Explorar interactividad con filtros personalizados
- Desarrollar capacidades de innovación en proyectos web

## 🛠️ Tecnologías Utilizadas

- **Backend:** PHP 7.4+
- **Base de Datos:** MySQL 5.7+
- **Frontend:** HTML5, CSS3, JavaScript ES6
- **Framework CSS:** Bootstrap 5.3.0
- **Iconos:** Font Awesome 6.0.0
- **Comunicación:** AJAX con Fetch API

## 📁 Estructura del Proyecto

```
proyecto/
├── database.sql              # Script de creación de BD
├── conexion.php              # Configuración de conexión
├── listado.php               # Ejercicio 1 - Listado simple
├── listado_paginado.php      # Ejercicio 2 - Listado paginado
├── listado_avanzado.php      # Listado con filtros y Bootstrap
├── api_viviendas.php         # API REST para AJAX
├── ajax.js                   # JavaScript para interactividad
├── estilos.css               # Estilos personalizados
├── Informe_Actividad_20.md   # Informe técnico completo
└── README.md                 # Este archivo
```

## 🚀 Instalación y Configuración

### Requisitos Previos

- XAMPP, WAMP, MAMP o servidor web con PHP y MySQL
- Navegador web moderno
- Editor de código (recomendado: Visual Studio Code)

### Pasos de Instalación

1. **Clonar o descargar el proyecto**
   ```bash
   git clone [URL_DEL_REPOSITORIO]
   cd actividad-20-listados-dinamicos
   ```

2. **Configurar la base de datos**
   - Abrir phpMyAdmin o cliente MySQL
   - Importar el archivo `database.sql`
   - Verificar que se creó la base de datos `inmobiliaria`

3. **Configurar la conexión**
   - Editar `conexion.php` si es necesario
   - Verificar credenciales de MySQL (usuario, contraseña)

4. **Ejecutar el proyecto**
   - Colocar archivos en directorio del servidor web
   - Acceder a `http://localhost/proyecto/listado.php`

## 📖 Funcionalidades

### Ejercicio 1: Listado Simple
- **Archivo:** `listado.php`
- **Descripción:** Muestra todas las viviendas en formato de tarjetas
- **Características:**
  - Conexión a base de datos
  - Consulta SQL completa
  - Diseño responsivo
  - Navegación entre vistas

### Ejercicio 2: Listado Paginado
- **Archivo:** `listado_paginado.php`
- **Descripción:** Implementa paginación con 5 registros por página
- **Características:**
  - Paginación completa (Primera, Anterior, Siguiente, Última)
  - Numeración de páginas con elipsis
  - Información de estado
  - Navegación intuitiva

### Listado Avanzado
- **Archivo:** `listado_avanzado.php`
- **Descripción:** Sistema completo con filtros dinámicos y AJAX
- **Características:**
  - Filtros múltiples (tipo, zona, dormitorios, precio, extras)
  - Carga asíncrona sin recarga de página
  - Vista en cuadrícula y lista
  - Diseño moderno con Bootstrap
  - Paginación dinámica

## 🎨 Características de Diseño

### Interfaz Moderna
- **Gradientes atractivos** en fondos y botones
- **Efectos glassmorphism** en las tarjetas
- **Animaciones suaves** en hover y transiciones
- **Diseño responsivo** para todos los dispositivos
- **Iconografía** con Font Awesome

### Experiencia de Usuario
- **Carga rápida** con optimizaciones
- **Filtros intuitivos** con validación
- **Navegación fluida** entre páginas
- **Feedback visual** en todas las interacciones

## 🔧 API REST

### Endpoint: `api_viviendas.php`

**Método:** POST

**Parámetros:**
- `tipo`: Tipo de vivienda (Casa, Departamento)
- `zona`: Zona geográfica (Norte, Sur, Este, Oeste, Centro)
- `dormitorios`: Cantidad de dormitorios (1-5)
- `precio_min`: Precio mínimo
- `precio_max`: Precio máximo
- `extras[]`: Array de extras (Piscina, Jardín, Garage)
- `pagina`: Número de página
- `registros_por_pagina`: Registros por página

**Respuesta JSON:**
```json
{
  "success": true,
  "viviendas": [...],
  "pagina_actual": 1,
  "total_paginas": 3,
  "total_registros": 15,
  "registros_mostrados": 6
}
```

## 📊 Base de Datos

### Tabla: viviendas

| Campo | Tipo | Descripción |
|-------|------|-------------|
| id | INT(3) | Clave primaria autoincremental |
| tipo | VARCHAR(15) | Tipo de vivienda |
| zona | VARCHAR(15) | Zona geográfica |
| direccion | VARCHAR(30) | Dirección |
| dormitorios | INT(1) | Cantidad de dormitorios |
| precio | FLOAT(10,2) | Precio en pesos |
| tamano | INT(5) | Tamaño en m² |
| extras | SET | Extras disponibles |

## 🎯 Innovaciones Implementadas

### Funcionalidades Avanzadas
- ✅ **Filtros combinados** - Múltiples filtros simultáneos
- ✅ **Búsqueda en tiempo real** - Sin recarga de página
- ✅ **Vista dual** - Cuadrícula y lista
- ✅ **Paginación inteligente** - Con elipsis y navegación completa
- ✅ **Validación robusta** - Frontend y backend

### Optimizaciones
- ✅ **Prepared statements** - Prevención de SQL injection
- ✅ **Carga asíncrona** - Mejor rendimiento
- ✅ **CSS optimizado** - Variables y selectores eficientes
- ✅ **JavaScript modular** - Código organizado y reutilizable

## 📱 Responsive Design

El proyecto está optimizado para:
- **Móviles** (320px - 768px)
- **Tablets** (768px - 1024px)
- **Desktop** (1024px+)

## 🐛 Solución de Problemas

### Error de Conexión a BD
- Verificar que MySQL esté ejecutándose
- Comprobar credenciales en `conexion.php`
- Asegurar que la base de datos `inmobiliaria` existe

### Problemas con AJAX
- Verificar que `api_viviendas.php` es accesible
- Comprobar la consola del navegador para errores
- Asegurar que el servidor web soporta PHP

### Estilos No Se Aplican
- Verificar que `estilos.css` se carga correctamente
- Comprobar la ruta de Bootstrap y Font Awesome
- Limpiar caché del navegador

## 📚 Documentación Adicional

- **Informe Técnico:** `Informe_Actividad_20.md`
- **Comentarios en código:** Todos los archivos están documentados
- **Estructura de BD:** Ver `database.sql`

## 👨‍💻 Autor

**Estudiante:** [Nombre del Estudiante]  
**Materia:** Proyecto de Implementación de Sitios web Dinámicos  
**Institución:** EEST N.º 1 - "Eduardo Ader" Vicente López  
**Año:** 2025  

## 📄 Licencia

Este proyecto es parte de una actividad académica y está destinado únicamente para fines educativos.

## 🔗 Enlaces Útiles

- [Documentación PHP](https://www.php.net/manual/)
- [Documentación MySQL](https://dev.mysql.com/doc/)
- [Bootstrap 5](https://getbootstrap.com/docs/5.3/)
- [Font Awesome](https://fontawesome.com/)

---

*Desarrollado con ❤️ para la Actividad 20 - Listados y Filtrados Dinámicos*
