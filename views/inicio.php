<?php
  require_once 'backend/productos.php';
  $producto = new Producto();
  $productos = $producto->getProductos(4);
?>
<!-- Cátalogo de productos -->
<div class="Conthcc">
  <?php while($dato = $productos->fetch_object()): ?>
    <div class="product">
      <img src="assets/productos/<?= $dato->nombre_imagen ?>">
      <h3><?= $dato->nombre_producto ?></h3>
      <p>Precio: <?= $dato->valor_producto ?></p>
      <form action="carrito.php" method="POST">
        <input type="hidden" name="id_producto" value="<?= $dato->id_producto ?>">
        <input type="hidden" name="nombre" value="<?= $dato->nombre_producto ?>">
        <input type="hidden" name="precio" value="<?= $dato->valor_producto ?>">
        <button type="submit" class="Bt1">Agregar al carrito</button>
      </form>
      
    </div>
  <?php endwhile; ?>
    <!-- Fin del bucle -->
  
</div>