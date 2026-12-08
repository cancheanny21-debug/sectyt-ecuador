# Guía de exposición

Duración sugerida: mostrar la tienda y después el efecto del stock en el panel.

## Orden

1. Portada: eslogan, categorías y una foto real del catálogo.
2. Buscar `1580`. Mostrar el estado agotado y el botón deshabilitado.
3. Abrir la excavadora `1535`, agregar 1 unidad y registrar un pedido de demostración con un correo `@sectyt.test`.
4. Mostrar que el pedido queda pendiente y que el stock de esa excavadora sigue igual.
5. Entrar al panel. Confirmar el pedido y volver a inventario: el stock bajó 1.
6. Cancelar ese pedido y mostrar que el stock volvió.
7. Mencionar que confirmar dos veces no vuelve a descontar, porque el estado ya no es pendiente.

## Datos que no hay que inventar en la exposición

- Los precios y las fichas salen del PDF por unidad.
- HUINA 1580 y HUINA 1577 están agotados en el catálogo.
- El stock distinto de cero es de demostración.
- No hay pasarela de pago.
- La base está en XAMPP: MariaDB 10.4.32, puerto 3306, base `sectyt_ecuador_db`, visible en `http://localhost/phpmyadmin`. Laravel 13 la admite desde MariaDB 10.3.
- El servidor de esta aplicación usa el puerto 8002.

## Si piden cambiar algo en vivo

Un cambio seguro: el precio de un producto en el panel, o el stock desde Inventario. El carrito leerá el precio nuevo en el siguiente agregado. Una venta ya registrada conserva el precio que tenía al crearse (`sale_details.unit_price`).
