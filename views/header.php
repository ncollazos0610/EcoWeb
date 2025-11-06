<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <title>Eco Shop</title>
  <link rel="stylesheet" href="<?= base_url ?>assets/css/style.css">
  <link rel="shortcut icon" href="<?= base_url ?>assets/images/logo.jpg">
</head>

<body>
  <!-- Franja superior imagen, login y busqueda -->
  <div class="Conthcj" style="width: 100%; height: 80px; background: #3c4e43">
    <div class="Conthcl" style="display: flex; align-items: center;">
      <img class="ImgLog2" src="<?= base_url ?>assets/images/logo.png" style="margin-left: 30px;">
      <h3 style="margin-left: 25px; Color: #d9d9d9">Eco Shop</h3>
    </div>
    <!-- Barra de de busqueda -->
    <form action="buscar.php" method="GET" class="search-form">
      <input type="text" name="q" placeholder="Buscar productos..." required class="search-input">
      <button type="submit" class="BtnBuscar">Buscar</button>
    </form>
    <div class="Conthcr" style="display: flex; align-items: center;">
      <a href="<?= base_url ?>registro.php" class="btn ghost">Registrarse</a>
      <img class="ImgLog3" src="<?= base_url ?>assets/images/car.png">
      <img class="ImgLog3" src="<?= base_url ?>assets/images/user.png">
    </div>
  </div>
  <!-- Fin franja superior imagen, login y busqueda -->
  <!-- Barra de navegación - Menú -->
  <nav id="menu">
    <ul>
      <li><a href="<?= base_url ?>">Inicio</a></li>
      <li><a href="<?= base_url ?>products.php">Productos</a></li>
      <li><a href="<?= base_url ?>products.php">Ver</a></li>
    </ul>
  </nav>

  <!-- Fin barra de navegación - Menú -->

</body>

</html>