<?php
$grupos = $grupos ?? [];
$registros = $registros ?? [];
$grupoId = $grupoId ?? 0;
$tipo = $tipo ?? 'notas';
?>

<div class="tarjeta">

    <div class="tarjeta-cabecera">
        <h2>Generar reporte</h2>
    </div>

    <div class="tarjeta-cuerpo">

        <form method="get" action="index.php">

            <input type="hidden" name="route" value="reportes">

            <div class="fila-formulario">

                <div class="campo">
                    <label>Seleccione el grupo</label>

                    <select name="grupo" required>

                        <?php foreach ($grupos as $grupo): ?>

                            <option value="<?= (int)$grupo['id'] ?>"
                                <?= (int)$grupo['id'] === $grupoId
                                    ? 'selected' : '' ?>>

                                <?= e($grupo['nombre']) ?> -
                                <?= e($grupo['materia']) ?>

                            </option>

                        <?php endforeach; ?>

                    </select>
                </div>

                <div class="campo">
                    <label>Tipo de reporte</label>

                    <select name="tipo">

                        <option value="notas"
                            <?= $tipo === 'notas' ? 'selected' : '' ?>>
                            Reporte de notas
                        </option>

                        <option value="asistencia"
                            <?= $tipo === 'asistencia' ? 'selected' : '' ?>>
                            Reporte de asistencia
                        </option>

                    </select>
                </div>

            </div>

            <button type="submit" class="boton boton-primario">
                Generar reporte
            </button>

        </form>

    </div>

</div>

<div class="tarjeta">

    <div class="tarjeta-cabecera">

        <h2>
            <?= $tipo === 'notas'
                ? 'Reporte de notas'
                : 'Reporte de asistencia' ?>
        </h2>

    </div>

    <div class="tarjeta-cuerpo">

        <p>
            Total de registros: <?= count($registros) ?>
        </p>

        <?php if (!empty($registros)): ?>

            <button type="button"
                class="boton boton-primario"
                onclick="exportarCSV()">
                Descargar CSV
            </button>

            <div class="tabla-responsive">

                <table id="tablaReporte">

                    <thead>
                        <tr>

                            <?php foreach (array_keys($registros[0]) as $columna): ?>

                                <th>
                                    <?= e(ucfirst(str_replace('_', ' ', $columna))) ?>
                                </th>

                            <?php endforeach; ?>

                        </tr>
                    </thead>

                    <tbody>

                        <?php foreach ($registros as $registro): ?>

                            <tr>

                                <?php foreach ($registro as $valor): ?>

                                    <td><?= e((string)($valor ?? '')) ?></td>

                                <?php endforeach; ?>

                            </tr>

                        <?php endforeach; ?>

                    </tbody>

                </table>

            </div>

        <?php else: ?>

            <p>No hay registros para el reporte seleccionado.</p>

        <?php endif; ?>

    </div>

</div>

<a class="boton boton-primario"
    href="index.php?route=dashboard">
    Regresar al inicio
</a>

<script src="assets/js/reportes.js" defer></script>