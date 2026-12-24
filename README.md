# SIGEP — Sistema de Gestión de Parques y Espacios Públicos

![PHP](https://img.shields.io/badge/PHP-8.2-777BB4?style=flat&logo=php&logoColor=white)
![MariaDB](https://img.shields.io/badge/MariaDB-10.4-003545?style=flat&logo=mariadb&logoColor=white)
![Bootstrap](https://img.shields.io/badge/Bootstrap-5.3-7952B3?style=flat&logo=bootstrap&logoColor=white)
![Leaflet](https://img.shields.io/badge/Leaflet-1.9-199900?style=flat&logo=leaflet&logoColor=white)

Sistema web para administrar los parques y zonas verdes del cantón de Montes de Oca, Costa Rica. Reúne en un solo lugar la información que antes estaba repartida en varios archivos de Excel: inventario, inspecciones, control de plagas, rótulos, basureros, iluminación y presupuesto.

Lo desarrollé durante mi pasantía en el departamento **GPEP** de la **Municipalidad de Montes de Oca**.

![Panel de inicio](docs/capturas/02-inicio.png)

> Todas las capturas y la base de datos de este repositorio usan **datos inventados**. No se publica información real de la Municipalidad.

## Contenido

- [Funcionalidades](#funcionalidades)
- [Capturas](#capturas)
- [Un reto técnico](#un-reto-técnico)
- [Tecnologías](#tecnologías)
- [Instalación local](#instalación-local)
- [Roles](#roles)
- [Base de datos](#base-de-datos)
- [Estructura del proyecto](#estructura-del-proyecto)
- [Autora](#autora)

## Funcionalidades

**Parques**
- Registro, búsqueda y filtro por distrito.
- Ficha por parque con su inventario, inspecciones, rótulos, iluminación, foto y ubicación.
- Mapa interactivo con marcadores numerados y un color por distrito.

**Inventario e inspecciones**
- Mobiliario, canchas, cerramientos y zonas verdes, con su estado.
- Inspecciones de plagas, descargas de agua y especies vegetales.
- Seguimiento de los rótulos de no fumado, tenencia responsable y normas.

**Servicios y presupuesto**
- Control de hormigueros por lugar, con intervenciones, facturas y saldo por pagar.
- Basureros por distrito y día de recolección.
- Priorización de iluminación según el nivel de oscuridad y el avance del trámite.
- Órdenes de pedido con presupuesto, monto gastado y saldo calculado.

**Reportes y seguridad**
- Exportación a Excel y PDF, y descarga individual de los gráficos.
- Contraseñas protegidas con hash y consultas preparadas con PDO.
- Token CSRF en los formularios.
- Auditoría de los cambios, visible solo para administradores.

## Capturas

### Inicio de sesión
![Inicio de sesión](docs/capturas/01-login.png)

### Parques

![Lista de parques](docs/capturas/03-parques.png)

![Ficha de un parque](docs/capturas/04-ficha-parque.png)

### Inventario e inspecciones

| Inventario | Inspecciones |
|---|---|
| ![Inventario general](docs/capturas/05-inventario.png) | ![Inspecciones](docs/capturas/06-inspecciones.png) |

### Iluminación y basureros

| Iluminación | Basureros |
|---|---|
| ![Iluminación](docs/capturas/07-iluminacion.png) | ![Basureros](docs/capturas/08-basureros.png) |

### Hormigueros

| Lugares | Detalle por lugar |
|---|---|
| ![Hormigueros](docs/capturas/09-hormigueros.png) | ![Detalle de hormigueros](docs/capturas/10-hormigueros-ficha.png) |

### Órdenes de pedido

| Órdenes | Detalle de una orden |
|---|---|
| ![Órdenes de pedido](docs/capturas/11-ordenes.png) | ![Detalle de una orden](docs/capturas/12-orden-detalle.png) |

### Rótulos y administración

| Rótulos | Mi perfil |
|---|---|
| ![Rótulos](docs/capturas/13-rotulos.png) | ![Mi perfil](docs/capturas/14-perfil.png) |

| Usuarios | Auditoría |
|---|---|
| ![Usuarios](docs/capturas/15-usuarios.png) | ![Auditoría](docs/capturas/16-auditoria.png) |

## Un reto técnico

El mapa necesitaba la ubicación y la foto de cada parque, pero los archivos de origen no traían ni coordenadas ni imágenes. En lugar de cargarlas a mano, las obtuve del portal ArcGIS de la Municipalidad:

- **Coordenadas:** se descargaron en formato GeoJSON. Se calculó el centro de cada terreno y se relacionó con los parques por número de finca y por nombre.
- **Fotos:** se extrajeron de los StoryMaps de cada distrito.

## Tecnologías

| Tecnología | Uso |
|---|---|
| PHP 8.2 | Backend, sin framework |
| MySQL / MariaDB | Base de datos, con acceso por PDO |
| Bootstrap 5.3 | Interfaz |
| Leaflet y OpenStreetMap | Mapa interactivo |
| Chart.js | Gráficos |
| SheetJS | Exportación a Excel |
| XAMPP | Entorno de desarrollo |
| IIS en Windows Server | Servidor de despliegue |

## Instalación local

**Requisitos:** [XAMPP](https://www.apachefriends.org/) con PHP 8.2 o superior, Git y conexión a internet para cargar las librerías y el mapa.

**1. Cloná el repositorio dentro de `htdocs`**

```bash
cd C:\xampp\htdocs
git clone https://github.com/Emurillo26/SIGEP_Parques_MO.git parques_mo
```

**2. Importá la base de datos**

En phpMyAdmin, abrí la pestaña **Importar** y seleccioná `database/gestion_parques.sql`. El archivo crea la base, las tablas y los datos de ejemplo.

**3. Revisá la conexión**

`config/db.php` ya funciona con la configuración inicial de XAMPP. Si tu MySQL tiene otro usuario o contraseña, cambialos ahí, sin subir ese cambio al repositorio.

**4. Abrí el sistema**

Entrá a `http://localhost/parques_mo/` con cualquiera de estos usuarios de prueba. La contraseña de todos es `Demo2026!`.

| Correo | Rol |
|---|---|
| `admin@ejemplo.com` | Administrador |
| `inspector@ejemplo.com` | Inspector |
| `consulta@ejemplo.com` | Consulta |

> Estos usuarios son solo para pruebas locales. No los usés en un servidor real.

Para IIS se incluye un archivo `web.config`.

## Roles

El sistema tiene tres roles: **Administrador**, **Inspector** y **Consulta**. En esta versión, la gestión de usuarios y la auditoría son exclusivas del Administrador. Los demás módulos están disponibles para todos los usuarios con sesión iniciada.

## Base de datos

| Grupo | Tablas |
|---|---|
| Parques | `parques`, `distritos` |
| Inventario | `inventario_levantamiento`, `mobiliario`, `canchas`, `cerramientos`, `zonas_verdes`, `edificaciones` |
| Inspecciones | `reportes_aguas`, `inspecciones_vegetacion`, `rotulos` |
| Control de plagas | `control_plagas`, `intervenciones`, `plaga_facturas` |
| Servicios | `basureros`, `iluminacion` |
| Presupuesto | `facturas`, `factura_numeros`, `obras_cerramiento` |
| Seguridad | `usuarios`, `roles`, `auditoria` |

## Estructura del proyecto

```
SIGEP_Parques_MO/
├── assets/               # Estilos y scripts
├── config/db.php         # Conexión a la base de datos
├── database/
│   └── gestion_parques.sql   # Estructura y datos de ejemplo
├── docs/capturas/        # Imágenes de este README
├── includes/             # Sesión, seguridad, encabezado y pie
├── index.php             # Panel de inicio
├── login.php
├── *.php                 # Módulos del sistema
└── web.config            # Configuración para IIS
```

Cada módulo sigue el mismo patrón: `modulo.php` muestra la lista, `modulo_form.php` el formulario, `modulo_guardar.php` guarda y `modulo_eliminar.php` elimina.

## Autora

**Engel García Murillo** — [@Emurillo26](https://github.com/Emurillo26)

Proyecto de pasantía, Universidad Fidélitas, Costa Rica.
Organización: Municipalidad de Montes de Oca, departamento GPEP.

El código se comparte como parte de mi portafolio.
