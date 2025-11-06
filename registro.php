<?php
require_once 'config/parameters.php';
require_once 'config/db.php';
require_once 'views/header.php';
?>

<div class="Contptc Frm1">
  <form action="<?=base_url?>usuario/registrar" class="Contvcc Frm2 Brd15" method="post" style="margin-top: 40px;">
    <h4 class="titleform">Registrarse</h4><br>
    <img class="ImgLog2" src="<?=base_url?>assets/images/logo.png" style="margin-left: 30px;">
    
    <input type="text" name="cedula" placeholder="Cédula" pattern="[0-9]{6,10}" title="Solo números" required>
    <input type="text" name="nombre" placeholder="Nombre completo" required>
    <input type="email" name="email" placeholder="E-mail" required>
    <input type="text" name="direccion" placeholder="Dirección" required>
    <input type="tel" name="telefono" placeholder="Teléfono" pattern="[0-9]{7,10}" required>
    <input type="password" name="clave1" placeholder="Clave" required>
    <input type="password" name="clave2" placeholder="Reingrese Clave" required>
    
    <div class="Conthcj">
      <input type="submit" class="Bt4b" value="Registrarse">
      <input type="button" class="Bt4r" value="Cancelar" onclick="location.href='<?= base_url ?>'">
    </div>
  </form>
</div>
