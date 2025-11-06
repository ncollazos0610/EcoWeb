<?php
require_once 'config/parameters.php';
require_once 'config/db.php';
require_once 'views/header.php';

$db = Database::connect();

// Consulta: productos con su marca e imagen principal (si tiene varias, toma la primera)
$sql = "
    SELECT 
        p.id_producto,
        p.nombre_producto,
        p.descripcion_producto,
        p.valor_producto,
        m.nombre_marca,
        (
            SELECT i.nombre_imagen 
            FROM imagenes i 
            WHERE i.id_producto_imagen = p.id_producto 
            LIMIT 1
        ) AS nombre_imagen
    FROM productos p
    INNER JOIN marcas m ON p.id_marca_producto = m.id_marca
    ORDER BY p.id_producto DESC
";

$result = $db->query($sql);
?>

<div class="container" style="padding: 30px;">
    <h2 style="text-align:center; color:#000;">Productos disponibles</h2>

    <?php if ($result && $result->num_rows > 0): ?>
        <div class="productos" style="display: flex; flex-wrap: wrap; gap: 20px; justify-content: center;">
            <?php while ($row = $result->fetch_object()): ?>
                <div class="producto"
                    style="border: 1px solid #ccc; border-radius: 10px; padding: 15px; width: 250px; text-align: center; background: #f8f8f8;">
                    
                    <?php if (!empty($row->nombre_imagen) && file_exists("assets/productos/" . $row->nombre_imagen)): ?>
                        <!-- Imagen encontrada -->
                        <img src="<?= base_url ?>assets/productos/<?= htmlspecialchars($row->nombre_imagen) ?>"
                            alt="<?= htmlspecialchars($row->nombre_producto) ?>"
                            style="width: 150px; height: 150px; object-fit: cover; border-radius: 10px;">
                    <?php else: ?>
                        <!-- Imagen por defecto -->
                        <img src="<?= base_url ?>assets/productos/no-image.png"
                            alt="Sin imagen"
                            style="width: 150px; height: 150px; object-fit: cover; border-radius: 10px; opacity:0.6;">
                    <?php endif; ?>

                    <h3><?= htmlspecialchars($row->nombre_producto) ?></h3>
                    <p><?= htmlspecialchars($row->descripcion_producto) ?></p>
                    <p><strong>Marca:</strong> <?= htmlspecialchars($row->nombre_marca) ?></p>
                    <p><strong>Precio:</strong> $<?= number_format($row->valor_producto, 0, ',', '.') ?></p>
                </div>
            <?php endwhile; ?>
        </div>
    <?php else: ?>
        <p style="text-align:center;">No hay productos disponibles.</p>
    <?php endif; ?>
</div>
