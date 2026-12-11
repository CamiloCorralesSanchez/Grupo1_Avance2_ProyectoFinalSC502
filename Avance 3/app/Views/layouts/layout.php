<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title ?? 'Plataforma Académica') ?> — Plataforma Académica</title>
    <link rel="stylesheet" href="assets/css/app.css">
</head>
<body>
<?php if (is_logged_in()): ?>
<?php
$currentRoute = $_GET['route'] ?? 'dashboard';
$activeSection = match ($currentRoute) {
    'asistencia' => 'asistencia',
    'notas' => 'notas',
    'estudiantes', 'estudiante-form', 'ficha' => 'estudiantes',
    'reportes', 'csv-notas', 'csv-asistencia' => 'reportes',
    'grupos', 'grupo-form' => 'grupos',
    default => 'dashboard',
};
?>
<header class="encabezado">
    <div class="contenedor encabezado-inner">
        <p class="marca">Universidad Fidélitas<small>SC-502 · Gestión académica</small></p>
        <nav>
            <a
                class="<?= $activeSection === 'dashboard' ? 'activo' : '' ?>"
                href="index.php?route=dashboard"
                <?= $activeSection === 'dashboard' ? 'aria-current="page"' : '' ?>
            >
                Inicio
            </a>
            <a
                class="<?= $activeSection === 'asistencia' ? 'activo' : '' ?>"
                href="index.php?route=asistencia"
                <?= $activeSection === 'asistencia' ? 'aria-current="page"' : '' ?>
            >
                Asistencia
            </a>
            <a class="<?= $activeSection === 'notas' ? 'activo' : '' ?>" href="index.php?route=notas" <?= $activeSection === 'notas' ? 'aria-current="page"' : '' ?>>Notas</a>
            <a
                class="<?= $activeSection === 'estudiantes' ? 'activo' : '' ?>"
                href="index.php?route=estudiantes"
                <?= $activeSection === 'estudiantes' ? 'aria-current="page"' : '' ?>
            >
                Estudiantes
            </a>
            <a
                class="<?= $activeSection === 'reportes' ? 'activo' : '' ?>"
                href="index.php?route=reportes"
                <?= $activeSection === 'reportes' ? 'aria-current="page"' : '' ?>
            >
                Reportes
            </a>
            <a class="<?= $activeSection === 'grupos' ? 'activo' : '' ?>" href="index.php?route=grupos" <?= $activeSection === 'grupos' ? 'aria-current="page"' : '' ?>>Grupos</a>
            <a class="nav-salir" href="index.php?route=logout">Salir</a>
        </nav>
    </div>
</header>
<div class="hero"><div class="contenedor hero-contenido">
    <?php if (!empty($heroSubtitle)): ?><p class="subtitulo"><?= e($heroSubtitle) ?></p><?php endif; ?>
    <h1><?= e($heroTitle ?? $title ?? '') ?></h1>
</div></div>
<?php endif; ?>
<main><div class="contenedor">
<?php foreach (['success','error'] as $key): if ($message = flash($key)): ?>
    <div class="alerta <?= $key === 'success' ? 'alerta-exito' : 'alerta-peligro' ?>"><?= e($message) ?></div>
<?php endif; endforeach; ?>
<?php require $viewPath; ?>
</div></main>
<footer class="pie">Universidad Fidélitas · SC-502 · Proyecto final</footer>
<script src="assets/js/app.js"></script>
</body>
</html>
