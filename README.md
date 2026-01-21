# Laravel Multitenant Ecommerce

Este proyecto es un sistema Multi-Tenant desarrollado con **Laravel 11** y la librería **Stancl/Tenancy**. Permite desplegar y administrar múltiples tiendas en línea (tenants) desde un único panel centralizado, donde cada tienda opera con su propia base de datos, productos y credenciales, garantizando un aislamiento total de datos.

## 🚀 Características Principales

*   **Arquitectura Multi-Tenant**: Bases de datos separadas por tenant para máxima seguridad.
*   **Panel Central (Super Admin)**: Gestión de clientes, creación de tiendas y control de suscripciones.
*   **Panel de Tenant**: Cada tienda tiene su propio administrador para gestionar inventario, precios y configuraciones.
*   **Diseño Personalizable**: Sistema de temas donde cada tenant puede tener su propia identidad visual (colores, banners).
*   **Catálogo Público**: Vista frontal (Storefront) optimizada y moderna con diseño "Glassmorphism".

---

## � Instalación con Docker (Recomendado para BD)

El proyecto incluye un archivo `docker-compose.yml` preconfigurado para levantar la base de datos MySQL y PHPMyAdmin rápidamente.

### 1. Levantar Servicios
Ejecuta el siguiente comando para iniciar MySQL (Puerto 3308) y PHPMyAdmin (Puerto 8080):
```bash
docker-compose up -d
```

### 2. Configurar Entorno (.env)
Copia el archivo de ejemplo y configura la conexión para usar el contenedor Docker:
```bash
cp .env.example .env
php artisan key:generate
```

Edita tu archivo `.env` con estas credenciales específicas (definidas en docker-compose):
```ini
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3308         # Puerto mapeado en Docker
DB_DATABASE=multistore_central
DB_USERNAME=root
DB_PASSWORD='juan123*'
```

### 3. Migración y Semillas
Una vez conectada la base de datos, inicializa el sistema con los 5 tenants de demostración:
```bash
php artisan migrate:fresh --seed
```

### 4. Iniciar la Aplicación
Finalmente, levanta el servidor de desarrollo de Laravel:
```bash
npm install && npm run build
php artisan serve
```

---

## 🛠️ Instalación Manual (Sin Docker)

Si prefieres usar tu propio servidor MySQL local (XAMPP/MAMP/Laragon):

1.  **Clonar el repositorio**
    ```bash
    git clone <url-del-repositorio>
    cd Tenant
    ```

2.  **Instalar dependencias**
    ```bash
    composer install
    ```

3.  **Configurar .env**
    Asegúrate de apuntar a tu BD local (normalmente puerto 3306).
    ```bash
    cp .env.example .env
    php artisan key:generate
    ```

4.  **Ejecutar Migraciones y Servidor**
    ```bash
    php artisan migrate:fresh --seed
    npm install && npm run build
    php artisan serve
    ```

---

## 👥 Acceso y Usuarios

### 1. Panel Central (Super Admin)
Desde aquí se gestionan todas las tiendas.

*   **URL**: [http://localhost:8000/login](http://localhost:8000/login)
*   **Usuario**: `admin@multistore.com`
*   **Contraseña**: `password123`
*   **PHPMyAdmin**: [http://localhost:8080](http://localhost:8080) (Si usas Docker)

### 2. Tenants (Tiendas de Ejemplo)
El sistema incluye 5 tiendas pre-configuradas con inventario funcional.

> **Nota**: Para acceder a los subdominios localmente, asegúrate de que tu sistema resuelva `*.localhost` a `127.0.0.1`.

| Tienda | Dominio Público | URL Admin | Credenciales Admin |
| :--- | :--- | :--- | :--- |
| **Cocina Gourmet** | [http://cocina.localhost:8000](http://cocina.localhost:8000) | [Login](http://cocina.localhost:8000/admin/login) | `admin@cocina.com` / `password123` |
| **Ferretería El Maestro** | [http://ferreteria.localhost:8000](http://ferreteria.localhost:8000) | [Login](http://ferreteria.localhost:8000/admin/login) | `admin@ferreteria.com` / `password123` |
| **Joyería Brillante** | [http://joyeria.localhost:8000](http://joyeria.localhost:8000) | [Login](http://joyeria.localhost:8000/admin/login) | `admin@joyeria.com` / `password123` |
| **Gaming Zone** | [http://gamer.localhost:8000](http://gamer.localhost:8000) | [Login](http://gamer.localhost:8000/admin/login) | `admin@gamer.com` / `password123` |
| **Papelería Creativa** | [http://papeleria.localhost:8000](http://papeleria.localhost:8000) | [Login](http://papeleria.localhost:8000/admin/login) | `admin@papeleria.com` / `password123` |

---

## 📸 Evidencia de Funcionalidad

El sistema ha sido verificado con los siguientes hitos:

*   ✅ **Creación de Tenants**: 5 tiendas independientes generadas automáticamente y administrables.
*   ✅ **Aislamiento de Datos**: Cada tenant opera en su propia base de datos (Database-per-tenant).
*   ✅ **Personalización Visual**:
    *   *Cocina* (Rojo Profundo)
    *   *Gaming* (Verde Esmeralda)
    *   *Joyería* (Púrpura Real)
    *   *Ferretería* (Ámbar)
*   ✅ **Experiencia de Usuario**: Diseño moderno con transiciones suaves, header flotante y páginas de detalle de producto completas.
