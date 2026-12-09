# Manual técnico

## Arquitectura

Laravel 13, Blade, Bootstrap 5.3 y Eloquent. La interfaz pública y el panel comparten la base `sectyt_ecuador_db`.

Zona horaria: `America/Guayaquil`. Idioma: español. Moneda: USD.

## Dónde está la base

La aplicación usa MySQL Community Server 8.4.13, edición GPL.

| Dato | Valor |
| --- | --- |
| Motor | MySQL Community Server 8.4.13 |
| Comentario de versión | MySQL Community Server - GPL |
| Host y puerto | `127.0.0.1:3306` |
| Usuario | `root` sin contraseña |
| Base | `sectyt_ecuador_db` |
| Pruebas | `sectyt_ecuador_testing` |
| Instalación | `C:\mysql-8.4` |
| phpMyAdmin | `http://localhost/phpmyadmin`, segundo servidor |
| Cotejamiento | `utf8mb4_unicode_ci` |

La consulta de comprobación es `SELECT VERSION(), @@version_comment, @@port`. El resultado de esta entrega fue `8.4.13`, `MySQL Community Server - GPL`, puerto `3306`.

Las tablas se crearon con `php artisan migrate`. Los registros se copiaron desde el respaldo, con los mismos identificadores: 9 categorías, 38 productos, 3 clientes, 1 usuario, 290 unidades y 5 claves foráneas. No se volvió a ejecutar el seeder, para no duplicar ni resetear el stock.

## Tablas

`users`, `categories`, `products`, `customers`, `sales`, `sale_details`, más las tablas de sesión, caché y trabajos de Laravel.

Relaciones:

- Category hasMany Product
- Customer hasMany Sale
- User hasMany Sale (`user_id` nulo si el pedido nació en la tienda)
- Sale hasMany SaleDetail
- Product hasMany SaleDetail
- Las ventas y los detalles restringen el borrado del cliente y del producto. El detalle se elimina en cascada con la venta.

## Pedido e inventario

`SaleService::register()` abre una transacción, bloquea cada producto con `lockForUpdate()`, copia el precio guardado en MySQL y crea la venta en estado `pendiente`. No descuenta stock.

`confirm()` solo acepta un pendiente, vuelve a bloquear los productos y descuenta. Si no alcanza, la transacción se revierte.

`deliver()` pasa de confirmado a entregado sin tocar el stock.

`cancel()` devuelve las unidades solo si el estado era confirmado o entregado.

## Fotos

Los JPEG están en `public/assets/catalog/`. El nombre del archivo es el modelo en minúsculas. `ProductSeeder` guarda esa ruta en `products.image`. `Product::imageUrl()` distingue esas fotos de una imagen subida luego al disco `public`.

El logotipo circular de SECTYT ECUADOR está en `public/assets/img/sectyt-logo.jpg`. No se usa la marca COMPUMEGATRON como logo de la aplicación.

Las páginas finales del PDF son coleccionables y no forman parte de este catálogo de control remoto.

## Seguridad aplicada

- Rutas de administración con middleware `auth` y `admin`.
- El login limita 5 intentos por correo e IP.
- Formularios con CSRF.
- El navegador no envía el precio: el servidor lee `products.price`.
- La cantidad no puede superar el stock ni al agregar al carrito ni al registrar o confirmar.
- El comprobante público solo se muestra en la sesión que registró el pedido.
- `.env` está en `.gitignore`.

## Pruebas

`php artisan test` cubre productos, categorías, clientes, inventario, panel, tienda, carrito y el flujo de stock. En la última ejecución de esta entrega pasaron 18 pruebas y 135 afirmaciones.
