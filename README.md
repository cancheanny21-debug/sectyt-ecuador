# SECTYT ECUADOR

Tienda y panel de administración para la comercialización de vehículos a control remoto.

Proyecto académico del Instituto Superior Tecnológico Alberto Enríquez (ISTAE), asignatura Programación Web Avanzada, grupo 01.

Integrantes:

- CABEZAS ALVAREZ DARWIN DAVID
- CANCHE MONTAÑO ANNY LISETH
- COLOBON ARBOLEDA MADY JASMIN

## Qué hace

- Tienda pública: inicio, catálogo, ficha, promociones, carrito y registro de pedido.
- Panel: productos, categorías, clientes, inventario, ventas y estadísticas leídas de la base de datos.
- El pedido nace pendiente. El stock baja al confirmar y vuelve si se cancela una venta ya confirmada o entregada.
- Las fotos salen del catálogo por unidad. Cada archivo corresponde al modelo recortado de esa página.
- No hay cobro real. El método de pago es solo una declaración.

## Base de datos en XAMPP

La base vive en el MariaDB que trae XAMPP.

- Servidor: `127.0.0.1`, puerto `3306`
- Motor: MariaDB 10.4.32 (`mariadb.org binary distribution`)
- Usuario: `root` sin contraseña
- Base de la aplicación: `sectyt_ecuador_db`
- Base de las pruebas: `sectyt_ecuador_testing`
- phpMyAdmin: `http://localhost/phpmyadmin` (Apache 2.4.58, PHP 8.2.12)

En phpMyAdmin el nombre se ve como `sectyt_ecuador`. El nombre completo es `sectyt_ecuador_db`. El cotejamiento de la conexión es `utf8mb4_unicode_ci`.

Laravel usa el controlador `mysql` para hablar con ese MariaDB. Ese nombre identifica el controlador; la conexión llega a XAMPP. Laravel 13 admite MariaDB 10.3 o superior.

La tienda se abre con `php artisan serve` en `http://127.0.0.1:8002`. Apache, dentro de XAMPP, sirve phpMyAdmin.

Este proyecto usa `sectyt_ecuador_db` y `sectyt_ecuador_testing`. Las demás bases del servidor quedan fuera.

## Requisitos

- PHP 8.3 o superior y Composer, para artisan
- XAMPP encendido, con MySQL/MariaDB en el puerto 3306

## Puesta en marcha

```powershell
composer install
copy .env.example .env
php artisan key:generate
php artisan migrate --force
php artisan db:seed --force
php artisan storage:link
php artisan serve --host=127.0.0.1 --port=8002
```

Abrir `http://127.0.0.1:8002`.

El administrador de demostración está en `.env.example` (`ADMIN_EMAIL` y `ADMIN_PASSWORD`). No se publica el archivo `.env`.

## Pruebas

```powershell
php artisan test
```

Las pruebas usan la base `sectyt_ecuador_testing`. Hay que crearla una vez en el mismo servidor.

## Documentación

- `docs/manual-usuario.md`
- `docs/manual-tecnico.md`
- `docs/guia-exposicion.md`
- `docs/capturas/`
