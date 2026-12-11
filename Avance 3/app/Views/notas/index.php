<div class="tarjeta">
    <div class="tarjeta-cabecera">
        <h2>Seleccionar grupo</h2>
    </div>
    <div class="tarjeta-cuerpo">
        <form method="get" action="index.php">
            <input type="hidden" name="route" value="notas">
            <div class="campo">
                <label>Grupo</label>
                <select name="grupo" onchange="this.form.submit()">
                    <?php foreach ($grupos as $grupo): ?>
                        <option
                            value="<?= (int)$grupo['id'] ?>"
                            <?= $grupoId == (int)$grupo['id'] ? 'selected' : '' ?>
                        >
                            <?= e($grupo['nombre'] . ' - ' . $grupo['materia']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
        </form>
    </div>
</div>

<?php if ($grupoId): ?>
    <div class="tarjeta">
        <div class="tarjeta-cabecera">
            <h2>Crear evaluación</h2>
        </div>
        <div class="tarjeta-cuerpo">
            <form method="post" action="index.php?route=evaluacion-crear">
                <input type="hidden" name="grupo_id" value="<?= (int)$grupoId ?>">

                <div class="fila-formulario">
                    <div class="campo">
                        <label>Título</label>
                        <input name="titulo" required>
                    </div>
                    <div class="campo">
                        <label>Tipo</label>
                        <select name="tipo">
                            <option value="cotidiano">Cotidiano</option>
                            <option value="tarea">Tarea</option>
                            <option value="examen">Examen</option>
                        </select>
                    </div>
                    <div class="campo">
                        <label>Puntos totales</label>
                        <input type="number" step="0.01" min="0.01" name="puntos_totales" required>
                    </div>
                    <div class="campo">
                        <label>Fecha</label>
                        <input type="date" name="fecha_entrega" required>
                    </div>
                </div>

                <button class="boton boton-primario" type="submit">Crear evaluación</button>
            </form>
        </div>
    </div>
<?php endif; ?>

<div class="tarjeta">
    <div class="tarjeta-cabecera">
        <h2>Evaluaciones y calificaciones</h2>
    </div>
    <div class="tarjeta-cuerpo">
        <?php if ($evaluaciones): ?>
            <form method="get" action="index.php" style="margin-bottom:12px">
                <input type="hidden" name="route" value="notas">
                <input type="hidden" name="grupo" value="<?= (int)$grupoId ?>">

                <div class="campo">
                    <label>Evaluación</label>
                    <select name="evaluacion" onchange="this.form.submit()">
                        <?php foreach ($evaluaciones as $ev): ?>
                            <option
                                value="<?= (int)$ev['id'] ?>"
                                <?= $evaluacionId == (int)$ev['id'] ? 'selected' : '' ?>
                            >
                                <?= e($ev['titulo'] . ' (' . $ev['tipo'] . ')') ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </form>
        <?php endif; ?>
    </div>

    <?php if ($calificaciones): ?>
        <form method="post" action="index.php?route=notas-guardar">
            <input type="hidden" name="grupo_id" value="<?= (int)$grupoId ?>">
            <input type="hidden" name="evaluacion_id" value="<?= (int)$evaluacionId ?>">

            <div class="tabla-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>Estudiante</th>
                            <th>Puntos</th>
                            <th>Estado</th>
                            <th>Observaciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($calificaciones as $fila): ?>
                            <tr>
                                <td><?= e($fila['apellidos'] . ', ' . $fila['nombre']) ?></td>
                                <td>
                                    <input
                                        type="number"
                                        step="0.01"
                                        min="0"
                                        name="puntos[<?= (int)$fila['id'] ?>]"
                                        value="<?= e($fila['puntos_obtenidos']) ?>"
                                    >
                                </td>
                                <td>
                                    <select name="estado[<?= (int)$fila['id'] ?>]">
                                        <option
                                            value="pendiente"
                                            <?= $fila['estado'] === 'pendiente' ? 'selected' : '' ?>
                                        >
                                            Pendiente
                                        </option>
                                        <option
                                            value="calificada"
                                            <?= $fila['estado'] === 'calificada' ? 'selected' : '' ?>
                                        >
                                            Calificada
                                        </option>
                                        <option
                                            value="no_entregada"
                                            <?= $fila['estado'] === 'no_entregada' ? 'selected' : '' ?>
                                        >
                                            No entregada
                                        </option>
                                    </select>
                                </td>
                                <td>
                                    <input
                                        name="observacion[<?= (int)$fila['id'] ?>]"
                                        value="<?= e($fila['observaciones']) ?>"
                                    >
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <div class="tarjeta-cuerpo">
                <button class="boton boton-primario" type="submit">Guardar calificaciones</button>
            </div>
        </form>
    <?php else: ?>
        <div class="tarjeta-cuerpo">No hay evaluaciones o calificaciones para mostrar.</div>
    <?php endif; ?>
</div>
