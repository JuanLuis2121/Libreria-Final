<?php
if (session_status() == PHP_SESSION_NONE) { 
    session_start(); 
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Librería Online</title>

    <!-- Bootstrap -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">

    <!-- CSS -->
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>

<!-- HERO COMPLETO (SIN NAVBAR ARRIBA) -->
<header class="hero">
    <div class="hero-content text-center">
        <h1 class="hero-title">Bienvenido a la Librería de Juan</h1>
        <p class="hero-subtitle">Historias que inspiran, aventuras que marcan</p>

        <div class="d-flex justify-content-center gap-3 mt-4">
            <a href="index.php" class="btn btn-nav">Libros</a>
            <a href="autores.php" class="btn btn-nav">Autores</a>
            <a href="contacto.php" class="btn btn-nav">Contacto</a>
        </div>
    </div>
</header>

<div class="container mt-4">
