# Guía de exposición

Duración sugerida: mostrar el CRUD y después el efecto del stock en una venta.

## Orden

1. Abrir `http://127.0.0.1:8002` e ingresar.
2. En **Productos**, mostrar **Nuevo producto**, **Ver**, **Editar** y **Eliminar**. La ficha trae la foto del catálogo.
3. Mostrar que HUINA 1580 está agotado.
4. En **Ventas**, registrar un pedido de la excavadora `1535`. Queda pendiente y el stock no cambia.
5. Confirmar el pedido y volver a inventario: el stock bajó 1.
6. Cancelar ese pedido y mostrar que el stock volvió.
7. Mencionar que confirmar dos veces no vuelve a descontar, porque el estado ya no es pendiente.

## Datos que no hay que inventar en la exposición

- Los precios y las fichas salen del PDF por unidad.
- HUINA 1580 y HUINA 1577 están agotados en el catálogo.
- El stock distinto de cero es de demostración.
- No hay pasarela de pago.
- El motor activo es MySQL Community Server 8.4.13 en `127.0.0.1:3306`, base `sectyt_ecuador_db`. En phpMyAdmin se elige el servidor MySQL Community Server 8.4.
- El servidor de esta aplicación usa el puerto 8002.

## Si piden cambiar algo en vivo

Un cambio seguro: el precio de un producto en el panel, o el stock desde Inventario. Una venta ya registrada conserva el precio que tenía al crearse (`sale_details.unit_price`).
