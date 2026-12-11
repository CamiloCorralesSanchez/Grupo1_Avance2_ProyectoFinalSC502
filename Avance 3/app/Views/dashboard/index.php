<div class="estadisticas">
    <div class="dato"><span class="numero"><?= count($ausencias) ?></span><span class="etiqueta">Estudiantes con ausencias críticas</span></div>
    <div class="dato"><span class="numero"><?= count($pendientes) ?></span><span class="etiqueta">Calificaciones pendientes</span></div>
    <div class="dato"><span class="numero"><?= $grupos ?></span><span class="etiqueta">Grupos activos</span></div>
    <div class="dato"><span class="numero"><?= $estudiantes ?></span><span class="etiqueta">Estudiantes activos</span></div>
</div>
<div class="tarjeta">
    <div class="tarjeta-cabecera"><h2>Ausencias injustificadas</h2></div>
    <div class="tabla-responsive">
        <table>
            <thead>
                <tr>
                    <th>Estudiante</th>
                    <th>Grupo</th>
                    <th>Ausencias</th>
                    <th>Última</th>
                    <th>Acción</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($ausencias as $fila): ?>
                    <tr>
                        <td><?= e($fila['apellidos'] . ', ' . $fila['nombre']) ?></td>
                        <td><?= e($fila['grupo_nombre']) ?></td>
                        <td><span class="insignia insignia-peligro"><?= (int)$fila['ausencias'] ?></span></td>
                        <td><?= e($fila['ultima']) ?></td>
                        <td>
                            <a class="boton boton-peligro" href="index.php?route=ficha&id=<?= (int)$fila['id'] ?>">
                                Ver ficha
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>

                <?php if (!$ausencias): ?>
                    <tr>
                        <td colspan="5">No existen alertas de ausencias actualmente.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<div class="tarjeta">
    <div class="tarjeta-cabecera"><h2>Notas pendientes</h2></div>
    <div class="tabla-responsive">
        <table>
            <thead>
                <tr>
                    <th>Estudiante</th>
                    <th>Grupo</th>
                    <th>Evaluación</th>
                    <th>Tipo</th>
                    <th>Acción</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($pendientes as $fila): ?>
                    <tr>
                        <td><?= e($fila['apellidos'] . ', ' . $fila['nombre']) ?></td>
                        <td><?= e($fila['grupo_nombre']) ?></td>
                        <td><?= e($fila['titulo']) ?></td>
                        <td><?= e($fila['tipo']) ?></td>
                        <td><a class="boton boton-aviso" href="index.php?route=notas">Ingresar nota</a></td>
                    </tr>
                <?php endforeach; ?>

                <?php if (!$pendientes): ?>
                    <tr>
                        <td colspan="5">No existen calificaciones pendientes.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
