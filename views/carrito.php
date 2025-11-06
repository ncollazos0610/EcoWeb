<?php
require_once 'config/parameters.php';
session_start();


if (!isset($_SESSION['carrito'])) {
    $_SESSION['carrito'] = [];
}


if (isset($_POST['id_producto'], $_POST['nombre'], $_POST['precio'])) {
    $id = $_POST['id_producto'];
    $nombre = $_POST['nombre'];
    $precio = $_POST['precio'];


    if (isset($_SESSION['carrito'][$id])) {
        $_SESSION['carrito'][$id]['cantidad']++;
    } else {
        $_SESSION['carrito'][$id] = [
            'nombre' => $nombre,
            'precio' => $precio,
            'cantidad' => 1
        ];
    }
}


header("Location: index.php");
exit;