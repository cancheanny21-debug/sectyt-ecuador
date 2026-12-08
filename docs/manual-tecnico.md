# Manual técnico

## Arquitectura

Laravel 13, Blade, Bootstrap 5.3 y Eloquent. La interfaz pública y el panel comparten la base `sectyt_ecuador_db`.

Zona horaria: `America/Guayaquil`. Idioma: español. Moneda: USD.

## Dónde está la base

La base está en el MariaDB de XAMPP.

| Dato | Valor |
| --- | --- |
| Programa | XAMPP |
| Motor | MariaDB 10.4.32 |
| Host y puerto | `127.0.0.1:3306` |
| Usuario | `root` sin contraseña |
| Base | `sectyt_ecuador_db` |
| Pruebas | `sectyt_ecuador_testing` |
| phpMyAdmin | `http://localhost/phpmyadmin` |
| Cotejamiento | `utf8mb4_unicode_ci` |

`DB_CONNECTION=mysql` en `.env` es el controlador de Laravel. La conexión llega al MariaDB de XAMPP. phpMyAdmin usa el PHP 8.2.12 de Apache. La aplicación usa el PHP de la consola y el puerto 8002.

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

`SaleService::register()` abre una transacción, bloquea cada producto con `lockForUpdate()`, copia el precio guardado en MariaDB y crea la venta en estado `pendiente`. No descuenta stock.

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
