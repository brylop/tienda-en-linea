# 🛍️ Tienda en Línea (E-commerce)

![PHP](https://img.shields.io/badge/PHP-8.x-777BB4?logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-8.x-4479A1?logo=mysql&logoColor=white)
![Arquitectura](https://img.shields.io/badge/Arquitectura-MVC-orange)
![Licencia](https://img.shields.io/badge/Licencia-MIT-green)

Tienda en línea (**e-commerce**) con catálogo de productos, carrito, pedidos, cupones,
favoritos y valoraciones. Construida en **PHP** con patrón **MVC** (autoload propio) y base
de datos **MySQL**.

## ✨ Características

- **Catálogo de productos** — productos con categorías, imágenes y tallas.
- **Carrito y pedidos** — gestión de pedidos con sus líneas de detalle.
- **Cupones de descuento** — aplicación de cupones en la compra.
- **Favoritos** — lista de productos favoritos por usuario.
- **Valoraciones** — reseñas y calificaciones de productos.
- **Mensajes** — comunicación/contacto dentro de la tienda.
- **Usuarios** — registro, autenticación y panel de administración.
- **Configuración** — parámetros generales de la tienda.

## 🛠️ Tecnologías

- **Backend:** PHP (patrón MVC con autoloader)
- **Base de datos:** MySQL / MariaDB
- **Frontend:** HTML, CSS, JavaScript
- **Entorno de desarrollo:** Laragon / Apache

## 📋 Requisitos

- PHP 8.0 o superior
- MySQL 8.x o MariaDB

## 🚀 Instalación

1. **Clonar el repositorio**
   ```bash
   git clone https://github.com/brylop/tienda-en-linea.git
   ```

2. **Crear e importar la base de datos**
   - Crea la base de datos e importa [`bk_basededatos.sql`](bk_basededatos.sql).

3. **Configurar la conexión**
   - Ajusta la configuración en `config/` con tus credenciales de MySQL.

4. **Levantar el proyecto**
   - Coloca la carpeta en el directorio web y accede a `index.php`.

## 🔑 Credenciales de demostración

| Usuario            | Contraseña   |
|--------------------|--------------|
| `admin@admin.com`  | `Xvito2013$` |

> Credenciales correspondientes a los datos de ejemplo. Cámbialas antes de cualquier uso real.

## 📂 Estructura del proyecto

```
mi_tienda/
├── assets/            # CSS, JS e imágenes
├── config/            # Configuración de conexión
├── controllers/       # Controladores (MVC)
├── models/            # Modelos de datos
├── views/             # Vistas
├── helpers/           # Funciones de apoyo
├── autoload.php       # Autocargador de clases
├── index.php          # Punto de entrada
└── bk_basededatos.sql # Esquema y datos de ejemplo
```

## 📸 Capturas

_Próximamente._

## 👤 Autor

**Brayan Lopez** — [github.com/brylop](https://github.com/brylop)

## 📄 Licencia

Distribuido bajo la licencia **MIT**. Consulta el archivo [LICENSE](LICENSE) para más detalles.
