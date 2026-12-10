# SECTYT ECUADOR

Gestión de vehículos a control remoto: productos, categorías, clientes, inventario y ventas.

Proyecto académico del Instituto Superior Tecnológico Alberto Enríquez (ISTAE), asignatura Programación Web Avanzada, grupo 01.

Integrantes:

- CABEZAS ALVAREZ DARWIN DAVID
- CANCHE MONTAÑO ANNY LISETH
- COLOBON ARBOLEDA MADY JASMIN

Repositorio: https://github.com/cancheanny21-debug/sectyt-ecuador

## Qué hace

Aplicación Laravel de gestión. Al abrir `http://127.0.0.1:8002` aparece el ingreso. Después, la barra lateral abre el CRUD:

- Productos: crear, consultar, editar y eliminar.
- Categorías: crear, consultar, editar y eliminar.
- Clientes: crear, consultar, editar y eliminar.
- Inventario: consultar y actualizar el stock.
- Ventas: registrar un pedido, confirmarlo, entregarlo o cancelarlo.

El pedido nace pendiente. El stock baja al confirmar y vuelve si se cancela una venta ya confirmada o entregada. Los formularios validan los datos antes de guardarlos. Las fotos salen del catálogo por unidad. No hay cobro real: el método de pago es solo una declaración.

Ingreso de demostración: `admin@sectyt.test` / `Sectyt-Demo-2026`. Esos valores están en `.env.example`. El archivo `.env` no se publica.

## Base de datos

El motor activo es MySQL Community Server 8.4.13, edición GPL.

- Servidor: `127.0.0.1`, puerto `3306`
- Usuario: `root` sin contraseña
- Base de la aplicación: `sectyt_ecuador_db`
- Base de las pruebas: `sectyt_ecuador_testing`
- Cotejamiento: `utf8mb4_unicode_ci`
- Instalación: `C:\mysql-8.4`
- phpMyAdmin: `http://localhost/phpmyadmin`, servidor **MySQL Community Server 8.4**

`php artisan serve` abre el puerto 8002 porque `.env` define `SERVER_PORT=8002`. El puerto 8000 queda libre para el otro proyecto.

Para que MySQL arranque como servicio de Windows, en una consola de administrador:

```powershell
C:\mysql-8.4\bin\mysqld.exe --install MySQL84 --defaults-file=C:\mysql-8.4\my.ini
net start MySQL84
```

Esta sesión no tenía permiso para registrar el servicio. El servidor quedó en ejecución en el puerto 3306 como proceso `mysqld` 8.4.13.

## Requisitos

- PHP 8.3 o superior y Composer
- MySQL Community Server 8.4 en el puerto 3306

## Puesta en marcha

```powershell
composer install
copy .env.example .env
php artisan key:generate
php artisan migrate --force
php artisan db:seed --force
php artisan storage:link
php artisan serve
```

Abrir `http://127.0.0.1:8002`.

El administrador de demostración está en `.env.example` (`ADMIN_EMAIL` y `ADMIN_PASSWORD`). No se publica el archivo `.env`.

## Pruebas

```powershell
php artisan test
```

Las pruebas usan la base `sectyt_ecuador_testing`. Hay que crearla una vez en el mismo servidor.

## Evidencia

Ingreso en `http://127.0.0.1:8002`.

![Ingreso administrativo](docs/capturas/ingreso.png)

Panel con los datos de la base: 38 productos, 9 categorías, 3 clientes y 290 unidades.

![Panel administrativo](docs/capturas/panel.png)

Formulario para crear un producto, en `http://127.0.0.1:8002/admin/productos/create`.

![Registrar producto](docs/capturas/registrar-producto.png)

## Documentación

- `docs/manual-usuario.md`
- `docs/manual-tecnico.md`
- `docs/guia-exposicion.md`
- `docs/capturas/`
