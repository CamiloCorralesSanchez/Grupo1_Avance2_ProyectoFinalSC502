<div class="tarjeta">
    <div class="tarjeta-cabecera">
        <h2><?= $grupo ? 'Editar grupo' : 'Nuevo grupo' ?></h2>
    </div>

    <div class="tarjeta-cuerpo">

        <form id="formGrupo" method="post"
            action="index.php?route=grupo-guardar">

            <input type="hidden" name="id"
                value="<?= (int)($grupo['id'] ?? 0) ?>">

            <div class="fila-formulario">

                <div class="campo">
                    <label>Nombre del grupo</label>
                    <input type="text" name="nombre"
                        value="<?= e($grupo['nombre'] ?? '') ?>"
                        required>
                </div>

                <div class="campo">
                    <label>Materia</label>
                    <input type="text" name="materia"
                        value="<?= e($grupo['materia'] ?? '') ?>"
                        required>
                </div>

                <div class="campo">
                    <label>Periodo</label>
                    <input type="text" name="periodo"
                        value="<?= e($grupo['periodo'] ?? '') ?>"
                        required>
                </div>

            </div>

            <h3>Porcentajes de evaluación</h3>

            <div class="fila-formulario">

                <div class="campo">
                    <label>Trabajo cotidiano (%)</label>
                    <input type="number" name="peso_cotidiano"
                        id="cotidiano" min="0" max="100"
                        step="0.01"
                        value="<?= e((string)($grupo['peso_cotidiano'] ?? 40)) ?>"
                        required>
                </div>

                <div class="campo">
                    <label>Tareas (%)</label>
                    <input type="number" name="peso_tareas"
                        id="tareas" min="0" max="100"
                        step="0.01"
                        value="<?= e((string)($grupo['peso_tareas'] ?? 20)) ?>"
                        required>
                </div>

                <div class="campo">
                    <label>Exámenes (%)</label>
                    <input type="number" name="peso_examenes"
                        id="examenes" min="0" max="100"
                        step="0.01"
                        value="<?= e((string)($grupo['peso_examenes'] ?? 40)) ?>"
                        required>
                </div>

            </div>

            <p id="totalPesos"></p>

            <button type="submit" id="btnGuardar"
                class="boton boton-primario">
                Guardar grupo
            </button>

            <a class="boton" href="index.php?route=grupos">
                Cancelar
            </a>

        </form>

    </div>
</div>

<div class="tarjeta">

    <div class="tarjeta-cabecera">
        <h2>Listado de grupos</h2>
    </div>

    <div class="tabla-responsive">

        <table>
            <thead>
                <tr>
                    <th>Grupo</th>
                    <th>Materia</th>
                    <th>Periodo</th>
                    <th>Cotidiano</th>
                    <th>Tareas</th>
                    <th>Exámenes</th>
                    <th>Acciones</th>
                </tr>
            </thead>

            <tbody>

                <?php foreach ($grupos as $fila): ?>

                    <tr>
                        <td><?= e($fila['nombre']) ?></td>
                        <td><?= e($fila['materia']) ?></td>
                        <td><?= e($fila['periodo']) ?></td>

                        <td><?= e((string)$fila['peso_cotidiano']) ?>%</td>
                        <td><?= e((string)$fila['peso_tareas']) ?>%</td>
                        <td><?= e((string)$fila['peso_examenes']) ?>%</td>

                        <td>

                            <a class="boton"
                                href="index.php?route=grupos&id=<?= (int)$fila['id'] ?>">
                                Editar
                            </a>

                            <form method="post"
                                action="index.php?route=grupo-eliminar"
                                style="display:inline"
                                onsubmit="return confirm('¿Eliminar este grupo?')">

                                <input type="hidden" name="id"
                                    value="<?= (int)$fila['id'] ?>">

                                <button type="submit"
                                    class="boton boton-peligro">
                                    Eliminar
                                </button>

                            </form>

                        </td>
                    </tr>

                <?php endforeach; ?>

                <?php if (!$grupos): ?>
                    <tr>
                        <td colspan="7">No hay grupos registrados.</td>
                    </tr>
                <?php endif; ?>

            </tbody>
        </table>

    </div>
</div>

<a class="boton boton-primario"
    href="index.php?route=dashboard">
    Regresar al inicio
</a>

<script src="assets/js/grupos.js" defer></script>