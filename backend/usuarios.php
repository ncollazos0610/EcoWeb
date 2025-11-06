<?php
  require_once 'config/conexion.php';

  class Usuario{
    private $db;

    public function __construct(){
      $this->db = Conexion::connect();
    }

    public function registrar(){
      $result = false;
      //captura datos del formulario
      return $result;
    }

  }
?>