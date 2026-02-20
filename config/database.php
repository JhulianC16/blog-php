<?php

$host = "localhost";
$db   = "blog_php";   // aún no existe, luego la creamos
$user = "root";
$pass = "";
$port = 3307;         // IMPORTANTE: el puerto que configuramos

try {
    $pdo = new PDO(
        "mysql:host=$host;port=$port;dbname=$db;charset=utf8",
        $user,
        $pass
    );

    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    //echo "✅ Conexión exitosa a MySQL";

} catch (PDOException $e) {
    echo "❌ Error de conexión: " . $e->getMessage();
}
