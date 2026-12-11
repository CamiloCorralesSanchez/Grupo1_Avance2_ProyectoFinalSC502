<div class="tarjeta">
    <div class="tarjeta-cabecera">
        <h2><?= e($title ?? 'Error') ?></h2>
    </div>
    <div class="tarjeta-cuerpo">
        <p><?= e($message ?? 'Ocurrió un error.') ?></p>
        <a class="boton boton-primario" href="index.php?route=dashboard">Volver al inicio</a>
    </div>
</div>
