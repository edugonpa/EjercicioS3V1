<?php

require_once "../models/Producto.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    Producto::crear($_POST["nombre"]);
    header("Location: ../views/index.php");
}