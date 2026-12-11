<div class="estadisticas">
    <div class="dato">
        <span class="numero"><?= number_format((float)$promedio['promedio'], 2) ?></span>
        <span class="etiqueta">Promedio ponderado</span>
    </div>
    <div class="dato">
        <span class="numero"><?= count($asistencias) ?></span>
        <span class="etiqueta">Registros de asistencia</span>
    </div>
    <div class="dato">
        <span class="numero"><?= count($alertas) ?></span>
        <span class="etiqueta">Alertas enviadas</span>
    </div>
</div>

<div class="tarjeta">
    <div class="tarjeta-cabecera">
        <h2>Datos del estudiante</h2>
    </div>
    <div class="tarjeta-cuerpo">
        <strong><?= e($estudiante['nombre'] . ' ' . $estudiante['apellidos']) ?></strong><br>
        <?= e($estudiante['grupo_nombre'] . ' · ' . $estudiante['materia'] . ' · ' . $estudiante['periodo']) ?><br>
        Encargado: <?= e($estudiante['encargado_nombre']) ?> (<?= e($estudiante['encargado_email']) ?>)
    </div>
</div>

<div class="tarjeta">
    <div class="tarjeta-cabecera">
        <h2>Historial de asistencia</h2>
    </div>
    <div class="tabla-responsive">
        <table>
            <thead>
                <tr>
                    <th>Fecha</th>
                    <th>Estado</th>
                    <th>Observaciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($asistencias as $fila): ?>
                    <tr>
                        <td><?= e($fila['fecha']) ?></td>
                        <td class="estado-<?= e($fila['estado']) ?>"><?= e($fila['estado']) ?></td>
                        <td><?= e($fila['observaciones']) ?></td>
                    </tr>
                <?php endforeach; ?>

                <?php if (!$asistencias): ?>
                    <tr>
                        <td colspan="3">Sin registros.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="tarjeta">
    <div class="tarjeta-cabecera">
        <h2>Historial de alertas</h2>
    </div>
    <div class="tarjeta-cuerpo">
        <form method="post" action="index.php?route=alerta" class="fila-formulario">
            <input type="hidden" name="estudiante_id" value="<?= (int)$estudiante['id'] ?>">
            <input type="hidden" name="grupo_id" value="<?= (int)$estudiante['grupo_id'] ?>">

            <div class="campo">
                <label>Tipo de alerta</label>
                <select name="tipo">
                    <option value="ausencias">Ausencias</option>
                    <option value="nota_incompleta">Nota incompleta</option>
                </select>
            </div>

            <div class="campo" style="align-self:end">
                <button class="boton boton-aviso" type="submit">Registrar alerta</button>
            </div>
        </form>

        <ul>
            <?php foreach ($alertas as $alerta): ?>
                <li><?= e($alerta['tipo']) ?> — <?= e($alerta['creado_en']) ?></li>
            <?php endforeach; ?>

            <?php if (!$alertas): ?>
                <li>Sin alertas registradas.</li>
            <?php endif; ?>
        </ul>
    </div>
</div>
<a class="boton" href="index.php?route=estudiantes">
    ← Regresar a estudiantes
</a>
<a class="boton" href="index.php?route=dashboard">
    🏠 Regresar al inicio
</a>