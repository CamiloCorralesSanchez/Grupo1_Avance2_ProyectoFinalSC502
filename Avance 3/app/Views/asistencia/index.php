<div class="tarjeta">
    <div class="tarjeta-cabecera">
        <h2>Seleccionar fecha y grupo</h2>
    </div>
    <div class="tarjeta-cuerpo">
        <form method="get" action="index.php">
            <input type="hidden" name="route" value="asistencia">

            <div class="fila-formulario">
                <div class="campo">
                    <label>Fecha</label>
                    <input type="date" name="fecha" value="<?= e($fecha) ?>">
                </div>

                <div class="campo">
                    <label>Grupo</label>
                    <select name="grupo">
                        <?php foreach ($grupos as $item): ?>
                            <option
                                value="<?= (int)$item['id'] ?>"
                                <?= $grupoId == (int)$item['id'] ? 'selected' : '' ?>
                            >
                                <?= e($item['nombre'] . ' - ' . $item['materia']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="campo" style="align-self:end">
                    <button class="boton boton-primario" type="submit">Cargar grupo</button>
                </div>
            </div>
        </form>
    </div>
</div>

<?php if ($grupo): ?>
    <div class="tarjeta">
        <div class="tarjeta-cabecera">
            <h2><?= e($grupo['nombre'] . ' · ' . $grupo['materia']) ?></h2>
        </div>

        <form method="post" action="index.php?route=asistencia-guardar">
            <input type="hidden" name="grupo_id" value="<?= (int)$grupoId ?>">
            <input type="hidden" name="fecha" value="<?= e($fecha) ?>">

            <div class="tabla-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>Estudiante</th>
                            <th>Estado</th>
                            <th>Observación</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($lista as $fila): ?>
                            <tr>
                                <td><?= e($fila['apellidos'] . ', ' . $fila['nombre']) ?></td>
                                <td>
                                    <select name="estado[<?= (int)$fila['id'] ?>]" required>
                                        <option value="presente" <?= ($fila['estado'] ?? '') === 'presente' ? 'selected' : '' ?>>
                                            Presente
                                        </option>
                                        <option value="tardia" <?= ($fila['estado'] ?? '') === 'tardia' ? 'selected' : '' ?>>
                                            Tardía
                                        </option>
                                        <option value="ausente" <?= ($fila['estado'] ?? '') === 'ausente' ? 'selected' : '' ?>>
                                            Ausente
                                        </option>
                                        <option value="justificada" <?= ($fila['estado'] ?? '') === 'justificada' ? 'selected' : '' ?>>
                                            Justificada
                                        </option>
                                    </select>
                                </td>
                                <td>
                                    <input
                                        name="observacion[<?= (int)$fila['id'] ?>]"
                                        value="<?= e($fila['observaciones'] ?? '') ?>"
                                    >
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <div class="tarjeta-cuerpo">
                <button class="boton boton-primario" type="submit">Guardar asistencia</button>
            </div>
        </form>
    </div>
<?php endif; ?>

<div class="tarjeta">
    <div class="tarjeta-cabecera">
        <h2>Historial del grupo</h2>
    </div>
    <div class="tabla-responsive">
        <table>
            <thead>
                <tr>
                    <th>Fecha</th>
                    <th>Estudiante</th>
                    <th>Estado</th>
                    <th>Observación</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($historial as $fila): ?>
                    <tr>
                        <td><?= e($fila['fecha']) ?></td>
                        <td><?= e($fila['apellidos'] . ', ' . $fila['nombre']) ?></td>
                        <td><?= e($fila['estado']) ?></td>
                        <td><?= e($fila['observaciones']) ?></td>
                    </tr>
                <?php endforeach; ?>

                <?php if (!$historial): ?>
                    <tr>
                        <td colspan="4">Sin historial.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
