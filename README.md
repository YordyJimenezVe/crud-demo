# CRUD Demo - Laravel + Filament 3

![Laravel](https://img.shields.io/badge/Laravel-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)
![Filament](https://img.shields.io/badge/Filament-FFAA00?style=for-the-badge&logo=filament&logoColor=white)

*[Read in English below](#english)*

---

## 🇪🇸 Español

Este es un proyecto de demostración (CRUD) construido con **Laravel 10/11** y **Filament v3**. Incluye un Panel de Administración responsivo, con soporte dinámico para intercambio de idiomas (Inglés / Español) y de temas oscuros y claros (Dark Mode / Light Mode).

### Características
- **Múltiples Modelos y Relaciones**: `User`, `Client`, `Employee`, `Order`.
- **Selector de Idioma**: Soporte para Español (🇪🇸) e Inglés (🇺🇸).
- **Selector de Tema**: Interruptor nativo de ☀️ Sol y 🌙 Luna en el panel superior.
- **Módulo de Reportes PDF**: Botón de acción para descargar pedidos generados.
- **Datos Semi-reales**: Se incluye un poblador de bases de datos (`Seeders`) estructurado con `Factories`.

### Requisitos Previos
- PHP >= 8.1
- Composer
- Node.js & npm
- MySQL u otro sistema compatible.

### Instalación

1. Clona el repositorio:
   ```bash
   git clone https://github.com/TU_USUARIO/crud-demo.git
   cd crud-demo
   ```

2. Instala las dependencias de PHP y Node:
   ```bash
   composer install
   npm install && npm run build
   ```

3. Configura las variables de entorno:
   - Copia `.env.example` a `.env`
   - Configura la conexión a la base de datos reemplazando en tu `.env` a: `DB_DATABASE=demo_crud`
   
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. Ejecuta las migraciones y puebla la base de datos (Seeders):
   ```bash
   php artisan migrate:fresh --seed
   ```
   > **Nota:** Esto creará automáticamente 20 Clientes, 10 Empleados, 50 Órdenes históricas y 2 usuarios administradores para las pruebas.

5. Inicia tu servidor local:
   ```bash
   php artisan serve
   ```
   > Ingresa al Demo visitando: `http://localhost:8000/admin`

### Credenciales de Acceso
Se han creado usuarios por defecto mediante los `Seeders` para que pruebes el sistema.
- **Admin**: `admin@demo.com` / Password: `password`
- **Empleado**: `employee@demo.com` / Password: `password`

---

## 🇬🇧 English

This is a demonstration project (CRUD) built with **Laravel 10/11** and **Filament v3**. It includes a responsive Admin Panel, with dynamic support for language switching (English / Spanish) and themes (Dark Mode / Light Mode).

### Features
- **Multiple Models and Relationships**: `User`, `Client`, `Employee`, `Order`.
- **Language Switcher**: Support for Spanish (🇪🇸) and English (🇺🇸).
- **Theme Switcher**: Native ☀️ Sun and 🌙 Moon toggle in the top bar.
- **PDF Reports Module**: Action button to download generated orders.
- **Dummy Data Seeders**: Includes a database seeder structured with `Factories`.

### Prerequisites
- PHP >= 8.1
- Composer
- Node.js & npm
- MySQL or other compatible systems.

### Installation

1. Clone the repository:
   ```bash
   git clone https://github.com/YOUR_USERNAME/crud-demo.git
   cd crud-demo
   ```

2. Install PHP and Node dependencies:
   ```bash
   composer install
   npm install && npm run build
   ```

3. Setup environment variables:
   - Copy `.env.example` to `.env`
   - Configure your database connection in `.env` to: `DB_DATABASE=demo_crud`
   
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. Run migrations and database Seeders:
   ```bash
   php artisan migrate:fresh --seed
   ```
   > **Note:** This will automatically generate 20 Clients, 10 Employees, 50 historical Orders, and 2 testing users.

5. Start the local server:
   ```bash
   php artisan serve
   ```
   > Log in to the Demo by visiting: `http://localhost:8000/admin`

### Access Credentials
Default dummy users have been created through the Seeders so you can test out the system out of the box.
- **Admin**: `admin@demo.com` / Password: `password`
- **Employee**: `employee@demo.com` / Password: `password`
