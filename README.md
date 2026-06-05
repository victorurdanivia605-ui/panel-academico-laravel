# Panel Académico Personal

Proyecto Laravel de ejemplo para practicar rutas, controladores, vistas Blade, modelos, migraciones, seeders y validación de formularios.

## Módulos

- Inicio con estadísticas generales.
- Perfil del estudiante.
- Materias cargadas desde base de datos.
- Proyectos prácticos definidos desde el controlador.
- Contacto con validación de formulario.

## Instalación

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan db:seed
php artisan serve
```

Luego abre:

```txt
http://127.0.0.1:8000
```

## Base de datos

El archivo `.env.example` está preparado para usar SQLite:

```env
DB_CONNECTION=sqlite
```

Antes de migrar, crea el archivo:

```bash
touch database/database.sqlite
```

En Windows también puedes crearlo manualmente como archivo vacío llamado `database.sqlite` dentro de la carpeta `database`.

## Rutas principales

- `/`
- `/perfil`
- `/materias`
- `/proyectos`
- `/contacto`
