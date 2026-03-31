<?php

require_once "../config/db.php";

class Producto {

    public static function crear($nombre) {
        global $pdo;
        $stmt = $pdo->prepare("INSERT INTO productos (nombre) VALUES (?)");
        $stmt->execute([$nombre]);
    }

    public static function listar() {
        global $pdo;
        return $pdo->query("SELECT * FROM productos")->fetchAll(PDO::FETCH_ASSOC);
    }
}