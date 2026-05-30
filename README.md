# Sistema de Gestión de Turnos (Simple & Clean)

Este es un sistema web ligero y responsivo para la gestión de turnos de atención al cliente. Está desarrollado en PHP nativo, Javascript moderno (Vanilla) y utiliza Bootstrap Icons para una interfaz de usuario limpia y profesional. Las consultas a la base de datos se manejan de manera segura y eficiente mediante la biblioteca **MeekroDB**.

## 🚀 Características Principales

El sistema se divide en tres vistas o módulos principales accesibles desde una interfaz de pestañas:

1. **Kiosko de Clientes**:
   - Interfaz simple para que los clientes ingresen su nombre y seleccionen el servicio o ventanilla al que desean dirigirse.
   - Generación dinámica de turnos y folios con códigos personalizados por servicio (ej. `C01` para Caja, `A01` para Atención al Cliente).
   - Indicador en tiempo real de la cantidad de personas en espera.

2. **Pantalla de Monitor / Panel Público**:
   - Diseñado para ser proyectado en salas de espera.
   - Muestra estadísticas rápidas del día: cantidad de clientes *En Espera*, *Atendiendo* y *Listos*.
   - Grid dividido en tres secciones claras:
     - **Siguientes**: Clientes en cola de espera.
     - **En Atención**: Clientes siendo atendidos actualmente (destacado en verde).
     - **Recientes**: Historial de los últimos turnos finalizados.

3. **Panel de Administración (Módulos)**:
   - Panel de control para el personal administrativo o cajeros.
   - Permite filtrar por ventanilla/servicio para ver la cola de espera específica de ese departamento.
   - **Llamar**: Pone en atención el siguiente turno de la cola.
   - **Listo / Finalizar**: Completa la atención del cliente actual y lo envía al historial.

---

## 🛠️ Requisitos del Sistema

Para ejecutar este proyecto en tu entorno local, necesitas tener instalado:

- **PHP** >= 7.4
- **MySQL / MariaDB**
- **Composer** (para gestionar la dependencia de MeekroDB)
- Un servidor local como **XAMPP**, **WampServer** o **Laragon**.

---

## 🔧 Instalación y Configuración

1. **Clonar o descargar el repositorio** en tu carpeta pública de servidor (ej. `C:/xampp/htdocs/sistema_turnos`).

2. **Instalar dependencias de PHP**:
   Abre una terminal en la carpeta raíz del proyecto y ejecuta:
   ```bash
   composer install
   ```
   *Esto creará la carpeta `vendor/` e instalará la librería MeekroDB.*

3. **Configurar la Base de Datos**:
   - Abre **phpMyAdmin** u otro gestor de bases de datos de tu preferencia.
   - Crea una base de datos llamada `sistema_turnos`.
   - Importa o ejecuta el siguiente script SQL para crear la estructura de tablas y cargar algunos servicios iniciales:

```sql
CREATE DATABASE IF NOT EXISTS `sistema_turnos` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `sistema_turnos`;

-- 1. Tabla: tipo_modulo (Servicios/Ventanillas disponibles)
CREATE TABLE IF NOT EXISTS `tipo_modulo` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `nombre` VARCHAR(100) NOT NULL,
  `digito` VARCHAR(5) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Carga inicial de servicios de prueba
INSERT INTO `tipo_modulo` (`id`, `nombre`, `digito`) VALUES
(1, 'Caja', 'C'),
(2, 'Atención al Cliente', 'A'),
(3, 'Soporte Técnico', 'S');

-- 2. Tabla: contador (Control de folios diarios por servicio)
CREATE TABLE IF NOT EXISTS `contador` (
  `fk_tipo_modulo` INT NOT NULL,
  `ultimo_turno` INT NOT NULL DEFAULT 0,
  `fecha` DATE NOT NULL,
  PRIMARY KEY (`fk_tipo_modulo`),
  FOREIGN KEY (`fk_tipo_modulo`) REFERENCES `tipo_modulo` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 3. Tabla: turno (Registro de tickets generados)
CREATE TABLE IF NOT EXISTS `turno` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `codigo` VARCHAR(10) NOT NULL,
  `fk_tipo_modulo` INT NOT NULL,
  `fk_modulo` INT DEFAULT 5,
  `fk_estado` INT NOT NULL DEFAULT 1 COMMENT '1=Espera, 2=Atendiendo, 3=Completado',
  `fk_usuario` INT DEFAULT 999,
  `fecha_hora_creacion` DATETIME NOT NULL,
  `fecha_hora_atencion` DATETIME DEFAULT NULL,
  `nombre_cliente` VARCHAR(150) NOT NULL,
  FOREIGN KEY (`fk_tipo_modulo`) REFERENCES `tipo_modulo` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
```

4. **Credenciales de la Base de Datos**:
   Si tu conexión local de MySQL no utiliza el usuario `root` y la contraseña `root`, asegúrate de actualizar las credenciales de conexión en la parte superior de los siguientes archivos:
   - `index.php` (Líneas 3-6)
   - `genera.php` (Líneas 5-8)
   - `atender_turno.php` (Líneas 4-7)
   - `finalizar_turno.php` (Líneas 4-7)

   *Ejemplo de bloque de configuración:*
   ```php
   DB::$user     = 'tu_usuario';
   DB::$password = 'tu_contraseña';
   DB::$dbName   = 'sistema_turnos';
   DB::$host     = 'localhost';
   ```

5. **¡Listo!** Abre tu navegador e ingresa a `http://localhost/sistema_turnos/` para utilizar la aplicación.

---

## 📁 Estructura del Proyecto

```text
sistema_turnos/
├── css/
│   ├── bootstrap.min.css     # Estilos base de Bootstrap (local)
│   └── sign-in.css           # Estilos complementarios
├── js/
│   ├── bootstrap.min.js      # Scripts de Bootstrap
│   ├── bootstrap.bundle.min.js
│   └── funciones.js          # Funciones generales auxiliares
├── vendor/                   # Dependencias instaladas por Composer (MeekroDB)
├── atender_turno.php         # Script PHP para iniciar la atención de un turno (Estado 2)
├── finalizar_turno.php       # Script PHP para finalizar la atención de un turno (Estado 3)
├── genera.php                # Script PHP para la creación de folios y registros (Transaccional)
├── index.php                 # Página principal y frontend del sistema
├── composer.json             # Definición de dependencias
├── composer.lock             # Registro exacto de versiones de dependencias
└── README.md                 # Este archivo informativo
```

---

## 🎨 Personalización Visual

El diseño cuenta con un estilo limpio y profesional basado en **variables CSS** (Custom Properties) ubicadas en la cabecera de `index.php`. Puedes modificar fácilmente la paleta de colores editando la sección `:root`:

```css
:root {
  --bg: #f9fafb;             /* Fondo de la app */
  --surface: #ffffff;        /* Fondo de tarjetas y tablas */
  --primary: #2563eb;        /* Azul corporativo principal */
  --success: #059669;        /* Verde para turnos activos */
  --danger: #dc2626;         /* Rojo para alertas y errores */
  ...
}
```
