# Manual de usuario

La aplicación está en español y los precios están en dólares. Los datos se leen de MySQL Community Server 8.4, base `sectyt_ecuador_db`, puerto 3306.

## Tienda

1. Abra `http://127.0.0.1:8002`.
2. En **Catálogo** puede buscar por nombre o modelo y filtrar por marca, categoría, precio, disponibilidad y orden.
3. **Ver detalles** abre la ficha: foto del catálogo, precio, escala, material, frecuencia, alcance y stock.
4. Si el producto dice **Agotado**, no se puede agregar al carrito. En el catálogo eso corresponde a HUINA 1580 y HUINA 1577.
5. **Agregar al carrito** guarda la selección en la sesión. El precio lo calcula el servidor.
6. En el carrito puede cambiar la cantidad, quitar una línea o vaciarlo.
7. **Registrar pedido** pide los datos del cliente y un método de pago declarado. No se cobra nada. El pedido queda **pendiente** y el stock no cambia todavía.

El stock mayor que cero es de demostración: el PDF no publica cantidades.

## Panel

1. Entre por **Acceso admin** con el correo y la clave de `.env.example`.
2. El panel muestra totales reales: productos, categorías, clientes, unidades, agotados, stock bajo, ventas, pendientes e ingresos.
3. Los ingresos suman solo pedidos confirmados y entregados.
4. En **Ventas** puede registrar un pedido eligiendo un cliente ya cargado, confirmarlo, marcarlo entregado o cancelarlo.
5. Confirmar descuenta el stock. Cancelar un pedido pendiente no lo devuelve, porque nunca se descontó. Cancelar uno confirmado o entregado sí lo devuelve.
6. No se puede confirmar dos veces ni cancelar dos veces.
7. Un producto con ventas no se elimina. Una categoría con productos tampoco. Un cliente con ventas tampoco.

## Clientes de demostración

Los tres clientes iniciales son ficticios y usan correos `@sectyt.test`.
