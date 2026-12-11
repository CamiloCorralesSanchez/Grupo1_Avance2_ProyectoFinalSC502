<div class="tarjeta">
    <div class="tarjeta-cabecera">
        <h2>Lista de estudiantes</h2>
        <a class="boton boton-primario" href="index.php?route=estudiante-editar">Nuevo estudiante</a>>Nuevo estudiante</a>
    </div>

    <div class="tarjeta-cuerpo">
        <form method="get" action="index.php">
            <input type="hidden" name="route" value="estudiantes">

            <div class="fila-formulario">
                <div class="campo">
                    <label>Filtrar por grupo</label>
                    <select name="grupo" onchange="this.form.submit()">
                        <option value="0">Todos</option>
                        <?php foreach ($grupos as $grupo): ?>
                            <option
                                value="<?= (int)$grupo['id'] ?>"
                                <?= $grupoId == (int)$grupo['id'] ? 'selected' : '' ?>
                            >
                                <?= e($grupo['nombre']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
        </form>
    </div>

    <div class="tabla-responsive">
        <table>
            <thead>
                <tr>
                    <th>Estudiante</th>
                    <th>Grupo</th>
                    <th>Encargado</th>
                    <th>Correo</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($estudiantes as $fila): ?>
                    <tr>
                        <td><?= e($fila['apellidos'] . ', ' . $fila['nombre']) ?></td>
                        <td><?= e($fila['grupo_nombre'] ?? '') ?></td>
                        <td><?= e($fila['encargado_nombre']) ?></td>
                        <td><?= e($fila['encargado_email']) ?></td>
                        <td>
                            <a class="boton" href="index.php?route=ficha&id=<?= (int)$fila['id'] ?>">Ficha</a>
                            <a class="boton" href="index.php?route=estudiante-form&id=<?= (int)$fila['id'] ?>">Editar</a>
                            <form
                                method="post"
                                action="index.php?route=estudiante-eliminar"
                                style="display:inline"
                            >
                                <input type="hidden" name="id" value="<?= (int)$fila['id'] ?>">
                                <button
                                    class="boton boton-peligro"
                                    type="submit"
                                    onclick="return confirm('¿Eliminar este estudiante?')"
                                >
                                    Eliminar
                                </button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>

                <?php if (!$estudiantes): ?>
                    <tr>
                        <td colspan="5">No hay estudiantes.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<a class="boton boton-primario" href="./index.php?route=dashboard">
    🏠 Regresar al inicio
</a>