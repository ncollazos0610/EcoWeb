<?php
require_once 'config/parameters.php';
require_once 'config/db.php';
require_once 'views/header.php';
require_once 'backend/productos.php';
$producto = new Producto();

// Captura lo que el usuario escribe
$busqueda = isset($_GET['q']) ? trim($_GET['q']) : '';
$resultados = $producto->buscarProductos($busqueda);

?>

<h2 style="text-align:center; color:#000;">
  Resultados para: "<?= htmlspecialchars($busqueda) ?>"
</h2>

<div class="Contchc" style="display:flex; justify-content:center; flex-wrap:wrap; gap:10px;">
  <?php if ($resultados && $resultados->num_rows > 0): ?>
    <?php while ($dato = $resultados->fetch_object()): ?>
      <div class="product"
        style="background:#f8f8f8; color:#000; padding:15px; border-radius:10px; text-align:center; width:250px;">
        <?php if (!empty($dato->nombre_imagen)): ?>
          <img src="assets/productos/<?= htmlspecialchars($dato->nombre_imagen) ?>"
            alt="<?= htmlspecialchars($dato->nombre_producto) ?>"
            style="width:150px; height:150px; object-fit:cover; border-radius:10px;">
        <?php else: ?>
          <img src="assets/productos/no-image.png" alt="Sin imagen"
            style="width:150px; height:150px; object-fit:cover; border-radius:10px; opacity:0.6;">
        <?php endif; ?>

        <h3><?= htmlspecialchars($dato->nombre_producto) ?></h3>
        <p><?= htmlspecialchars($dato->descripcion_producto) ?></p>
        <p><strong>Precio:</strong> $<?= number_format($dato->valor_producto, 0, ',', '.') ?></p>
      </div>
    <?php endwhile; ?>
  <?php else: ?>
    <p style="text-align:center; width:100%;">No se encontraron productos que coincidan con tu búsqueda.</p>
  <?php endif; ?>
</div>a