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

## Requisitos

- PHP 8.3 o superior
- Composer
- MariaDB o MySQL en `127.0.0.1:3306`
- Base `sectyt_ecuador_db`

En este equipo la base es MariaDB 10.4.32 de XAMPP, puerto 3306, usuario `root` sin contraseña. Laravel 13 admite MariaDB 10.3 o superior.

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
