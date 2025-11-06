<?php
require_once 'config/conexion.php';

class Producto
{
  private $db;

  public function __construct()
  {
    $this->db = Conexion::connect();
    // echo "Resultado de la conexión: ". $this->db->host_info;
  }

  public function getProductos($limit = 4)
  {
    $result = false;
    $sql = "SELECT id_producto, nombre_producto, valor_producto,
              nombre_imagen FROM productos, imagenes WHERE 
              id_producto = id_producto_imagen ORDER BY Rand() LIMIT $limit";
    $datos = $this->db->query($sql);
    if ($datos->num_rows > 0) {
      $result = $datos;
    }
    return $result;
  }
  
  public function buscarProductos($busqueda)
  {
    $busqueda = $this->db->real_escape_string($busqueda);

    $sql = "
      SELECT 
        p.id_producto,
        p.nombre_producto,
        p.descripcion_producto,
        p.valor_producto,
        (
          SELECT i.nombre_imagen 
          FROM imagenes i 
          WHERE i.id_producto_imagen = p.id_producto 
          LIMIT 1
        ) AS nombre_imagen
      FROM productos p
      WHERE p.nombre_producto LIKE '%$busqueda%'
      OR p.descripcion_producto LIKE '%$busqueda%'
      ORDER BY p.id_producto DESC
    ";

    return $this->db->query($sql);
  }
}
?>