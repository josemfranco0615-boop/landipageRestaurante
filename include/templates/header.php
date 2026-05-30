<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8">
  <title>Restaurante</title>
  <link rel="stylesheet" href="<?php echo BASE_URL; ?>assets/css/app.css">

  <!-- DataTables  -->
  <link rel="stylesheet" href="https://cdn.datatables.net/2.0.8/css/dataTables.dataTables.min.css">

  <script src="https://cdn.datatables.net/2.0.8/js/dataTables.min.js"></script>



  <!-- jQuery  -->
  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

  <!-- DataTables CSS -->
  <link rel="stylesheet" href="https://cdn.datatables.net/2.0.8/css/dataTables.dataTables.min.css">
  <link rel="stylesheet" href="https://cdn.datatables.net/responsive/3.0.2/css/responsive.dataTables.min.css">

  <!-- DataTables JS -->
  <script src="https://cdn.datatables.net/2.0.8/js/dataTables.min.js"></script>
  <script src="https://cdn.datatables.net/responsive/3.0.2/js/dataTables.responsive.min.js"></script>

</head>

<body>

  <!-- NAVBAR -->
  <header class="header">
    <div class="container nav">
      <div class="logo">🍴 Foodie</div>
      <nav>
        <a href="<?php echo BASE_URL; ?>index.php">Inicio</a>
        <a href="<?php echo BASE_URL; ?>index.php#menu">Menú</a>
        <a href="<?php echo BASE_URL; ?>index.php#galeria">Galeria</a>
        <a href="<?php echo BASE_URL; ?>contacto.php">Contacto</a>
        <?php if (session_status() === PHP_SESSION_NONE) session_start(); ?>

        <?php if (!empty($_SESSION['login'])): ?>

          <!-- 🔐 Usuario logueado -->
          <span class="nav-user">👤 <?= $_SESSION['usuario']; ?></span>

          <a href="<?= BASE_URL; ?>admin/logout.php" class="btn-salir">
            🚪 Salir
          </a>

        <?php else: ?>

          <!-- 🔓 Usuario no logueado -->
          <a href="<?= BASE_URL; ?>admin/login.php">
            Iniciar sesión
          </a>

        <?php endif; ?>

      </nav>
    </div>
  </header>