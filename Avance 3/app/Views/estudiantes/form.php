<div class="tarjeta">
    <div class="tarjeta-cabecera">
        <h2><?= $estudiante ? 'Editar estudiante' : 'Nuevo estudiante' ?></h2>
    </div>

    <div class="tarjeta-cuerpo">
        <form method="post" action="index.php?route=estudiante-guardar">
            <input
                type="hidden"
                name="id"
                value="<?= $estudiante ? (int)$estudiante['id'] : '' ?>"
            >

            <div class="fila-formulario">
                <div class="campo">
                    <label>Grupo</label>
                    <select name="grupo_id" required>
                        <?php foreach ($grupos as $grupo): ?>
                            <option
                                value="<?= (int)$grupo['id'] ?>"
                                <?= $estudiante && $estudiante['grupo_id'] == $grupo['id'] ? 'selected' : '' ?>
                            >
                                <?= e($grupo['nombre'] . ' - ' . $grupo['materia']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="campo">
                    <label>Nombre</label>
                    <input name="nombre" required value="<?= e($estudiante['nombre'] ?? '') ?>">
                </div>

                <div class="campo">
                    <label>Apellidos</label>
                    <input name="apellidos" required value="<?= e($estudiante['apellidos'] ?? '') ?>">
                </div>
            </div>

            <div class="fila-formulario">
                <div class="campo">
                    <label>Nombre del encargado</label>
                    <input
                        name="encargado_nombre"
                        required
                        value="<?= e($estudiante['encargado_nombre'] ?? '') ?>"
                    >
                </div>

                <div class="campo">
                    <label>Correo del encargado</label>
                    <input
                        type="email"
                        name="encargado_email"
                        required
                        value="<?= e($estudiante['encargado_email'] ?? '') ?>"
                    >
                </div>
            </div>

            <button class="boton boton-primario" type="submit">Guardar estudiante</button>
            <a class="boton" href="index.php?route=estudiantes">Cancelar</a>
        </form>
    </div>
</div>
