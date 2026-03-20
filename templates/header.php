<?php require_once __DIR__ . '/../config.php'; ?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Studioneon — Diseño, desarrollo y experiencias digitales</title>
  <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
</head>
<body>
  <div class="bg-grid"></div>
  <div class="bg-glow"></div>
  <div class="bg-noise"></div>

  <div class="loader" id="loader">
    <div class="loader-wrap">
      <div class="gear-box">
        <div class="gear"></div>
      </div>
      <small>Inicializando interfaz</small>
      <strong>STUDIONEON</strong>
    </div>
  </div>

  <header class="site-header">
    <nav class="nav">
      <a href="#inicio" class="brand">
        <span class="brand-title">Studioneon</span>
        <span class="brand-sub">Creative systems / web development</span>
      </a>

      <div class="nav-links">
        <a href="#servicios">Servicios</a>
        <a href="#proyectos">Proyectos</a>
        <a href="#stack">Stack</a>
        <a href="#contacto" class="cta-nav">Hablemos</a>
      </div>
    </nav>
  </header>