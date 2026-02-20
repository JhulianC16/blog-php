<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Mi Blog en PHP</title>
    <link rel="stylesheet" href="/BLOG-PHP/assets/css/styles.css">
</head>
<body>

<header>
    <h1>📝 Mi Blog</h1>
    <hr>
</header>