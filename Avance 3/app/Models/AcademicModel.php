<?php
final class AcademicModel extends AppModel
{
    public function grupos(int $usuarioId): array
    {
        $sql = 'SELECT * FROM grupos WHERE usuario_id = ? AND activo = 1 ORDER BY nombre';
        $statement = $this->db->prepare($sql);
        $statement->execute([$usuarioId]);
        return $statement->fetchAll();
    }

    public function grupo(int $id, int $usuarioId): ?array
    {
        $statement = $this->db->prepare('SELECT * FROM grupos WHERE id = ? AND usuario_id = ?');
        $statement->execute([$id, $usuarioId]);
        return $statement->fetch() ?: null;
    }

    public function guardarGrupo(array $data, int $usuarioId): void
    {
        $pesos = (float)$data['peso_cotidiano'] + (float)$data['peso_tareas'] + (float)$data['peso_examenes'];
        if (abs($pesos - 100) > 0.00001) {
            throw new InvalidArgumentException('Los pesos deben sumar 100%.');
        }
        if (!empty($data['id'])) {
            $statement = $this->db->prepare('UPDATE grupos SET nombre=?, materia=?, periodo=?, peso_cotidiano=?, peso_tareas=?, peso_examenes=? WHERE id=? AND usuario_id=?');
            $statement->execute([$data['nombre'], $data['materia'], $data['periodo'], $data['peso_cotidiano'], $data['peso_tareas'], $data['peso_examenes'], (int)$data['id'], $usuarioId]);
        } else {
            $statement = $this->db->prepare('INSERT INTO grupos (usuario_id,nombre,materia,periodo,peso_cotidiano,peso_tareas,peso_examenes) VALUES (?,?,?,?,?,?,?)');
            $statement->execute([$usuarioId, $data['nombre'], $data['materia'], $data['periodo'], $data['peso_cotidiano'], $data['peso_tareas'], $data['peso_examenes']]);
        }
    }

    public function eliminarGrupo(int $id, int $usuarioId): void
    {
        $statement = $this->db->prepare('UPDATE grupos SET activo=0 WHERE id=? AND usuario_id=?');
        $statement->execute([$id, $usuarioId]);
    }

    public function estudiantes(int $grupoId = 0): array
    {
        if ($grupoId) {
            $statement = $this->db->prepare('SELECT * FROM estudiantes WHERE grupo_id=? AND estado="activo" ORDER BY apellidos,nombre');
            $statement->execute([$grupoId]);
        } else {
            $statement = $this->db->query('SELECT e.*, g.nombre AS grupo_nombre, g.materia FROM estudiantes e JOIN grupos g ON g.id=e.grupo_id WHERE e.estado="activo" ORDER BY e.apellidos,e.nombre');
        }
        return $statement->fetchAll();
    }

    public function estudiante(int $id): ?array
    {
        $statement = $this->db->prepare('SELECT e.*, g.nombre AS grupo_nombre, g.materia, g.periodo FROM estudiantes e JOIN grupos g ON g.id=e.grupo_id WHERE e.id=?');
        $statement->execute([$id]);
        return $statement->fetch() ?: null;
    }

    public function guardarEstudiante(array $data): void
    {
        if (!filter_var($data['encargado_email'], FILTER_VALIDATE_EMAIL)) {
            throw new InvalidArgumentException('El correo del encargado no es válido.');
        }
        if (!empty($data['id'])) {
            $statement = $this->db->prepare('UPDATE estudiantes SET grupo_id=?,nombre=?,apellidos=?,encargado_nombre=?,encargado_email=? WHERE id=?');
            $statement->execute([$data['grupo_id'], $data['nombre'], $data['apellidos'], $data['encargado_nombre'], $data['encargado_email'], (int)$data['id']]);
        } else {
            $statement = $this->db->prepare('INSERT INTO estudiantes (grupo_id,nombre,apellidos,encargado_nombre,encargado_email) VALUES (?,?,?,?,?)');
            $statement->execute([$data['grupo_id'], $data['nombre'], $data['apellidos'], $data['encargado_nombre'], $data['encargado_email']]);
        }
    }

    public function eliminarEstudiante(int $id): void
    {
        $statement = $this->db->prepare('UPDATE estudiantes SET estado="inactivo" WHERE id=?');
        $statement->execute([$id]);
    }

    public function asistencia(int $grupoId, string $fecha): array
    {
        $statement = $this->db->prepare('SELECT e.id,e.nombre,e.apellidos,a.estado,a.observaciones FROM estudiantes e LEFT JOIN asistencias a ON a.estudiante_id=e.id AND a.fecha=? WHERE e.grupo_id=? AND e.estado="activo" ORDER BY e.apellidos,e.nombre');
        $statement->execute([$fecha, $grupoId]);
        return $statement->fetchAll();
    }

    public function guardarAsistencia(int $grupoId, string $fecha, array $estados, array $observaciones): void
    {
        $this->db->beginTransaction();
        try {
            foreach ($estados as $estudianteId => $estado) {
                if (!in_array($estado, ['presente','tardia','ausente','justificada'], true)) {
                    throw new InvalidArgumentException('Estado de asistencia no válido.');
                }
                $statement = $this->db->prepare('INSERT INTO asistencias (grupo_id,estudiante_id,fecha,estado,observaciones) VALUES (?,?,?,?,?) ON DUPLICATE KEY UPDATE estado=VALUES(estado),observaciones=VALUES(observaciones)');
                $statement->execute([$grupoId, (int)$estudianteId, $fecha, $estado, trim((string)($observaciones[$estudianteId] ?? '')) ?: null]);
            }
            $this->db->commit();
        } catch (Throwable $exception) {
            $this->db->rollBack();
            throw $exception;
        }
    }

    public function historialAsistencia(int $grupoId = 0, int $estudianteId = 0): array
    {
        $where = ' WHERE 1=1';
        $params = [];
        if ($grupoId) { $where .= ' AND a.grupo_id=?'; $params[] = $grupoId; }
        if ($estudianteId) { $where .= ' AND a.estudiante_id=?'; $params[] = $estudianteId; }
        $statement = $this->db->prepare('SELECT a.*,e.nombre,e.apellidos,g.nombre AS grupo_nombre FROM asistencias a JOIN estudiantes e ON e.id=a.estudiante_id JOIN grupos g ON g.id=a.grupo_id' . $where . ' ORDER BY a.fecha DESC');
        $statement->execute($params);
        return $statement->fetchAll();
    }

    public function evaluaciones(int $grupoId): array
    {
        $statement = $this->db->prepare('SELECT * FROM evaluaciones WHERE grupo_id=? ORDER BY fecha_entrega DESC');
        $statement->execute([$grupoId]);
        return $statement->fetchAll();
    }

    public function guardarEvaluacion(array $data): void
    {
        if ((float)$data['puntos_totales'] <= 0) {
            throw new InvalidArgumentException('Los puntos totales deben ser mayores que cero.');
        }
        $statement = $this->db->prepare('INSERT INTO evaluaciones (grupo_id,titulo,tipo,puntos_totales,fecha_entrega) VALUES (?,?,?,?,?)');
        $statement->execute([$data['grupo_id'],$data['titulo'],$data['tipo'],$data['puntos_totales'],$data['fecha_entrega']]);
    }

    public function calificaciones(int $evaluacionId): array
    {
        $statement = $this->db->prepare('SELECT c.*,e.nombre,e.apellidos,e.id AS estudiante_id FROM calificaciones c JOIN estudiantes e ON e.id=c.estudiante_id WHERE c.evaluacion_id=? ORDER BY e.apellidos,e.nombre');
        $statement->execute([$evaluacionId]);
        return $statement->fetchAll();
    }

    public function asegurarCalificaciones(int $evaluacionId, int $grupoId): void
    {
        $statement = $this->db->prepare('INSERT IGNORE INTO calificaciones (evaluacion_id,estudiante_id) SELECT ?,id FROM estudiantes WHERE grupo_id=? AND estado="activo"');
        $statement->execute([$evaluacionId,$grupoId]);
    }

    public function guardarCalificaciones(int $evaluacionId, array $puntos, array $estados, array $observaciones): void
    {
        $this->db->beginTransaction();
        try {
            foreach ($puntos as $calificacionId => $punto) {
                $punto = trim((string)$punto);
                $estado = $estados[$calificacionId] ?? 'pendiente';
                $statement = $this->db->prepare('UPDATE calificaciones SET puntos_obtenidos=?,nota_personalizada=NULL,estado=?,observaciones=? WHERE id=? AND evaluacion_id=?');
                $statement->execute([$punto === '' ? null : $punto,$estado,trim((string)($observaciones[$calificacionId] ?? '')) ?: null,(int)$calificacionId,$evaluacionId]);
            }
            $this->db->commit();
        } catch (Throwable $exception) {
            $this->db->rollBack();
            throw $exception;
        }
    }

    public function promedioEstudiante(int $estudianteId): array
    {
        $statement = $this->db->prepare('SELECT ev.tipo,ev.puntos_totales,c.puntos_obtenidos,c.nota_personalizada,g.peso_cotidiano,g.peso_tareas,g.peso_examenes FROM calificaciones c JOIN evaluaciones ev ON ev.id=c.evaluacion_id JOIN grupos g ON g.id=ev.grupo_id JOIN estudiantes es ON es.id=c.estudiante_id WHERE c.estudiante_id=? AND c.estado="calificada"');
        $statement->execute([$estudianteId]);
        $rows = $statement->fetchAll();
        $sumas = ['cotidiano'=>0.0,'tarea'=>0.0,'examen'=>0.0];
        $cantidades = ['cotidiano'=>0.0,'tarea'=>0.0,'examen'=>0.0];
        foreach ($rows as $row) {
            $nota = $row['nota_personalizada'] !== null ? (float)$row['nota_personalizada'] : ((float)$row['puntos_totales'] > 0 ? ((float)$row['puntos_obtenidos']/(float)$row['puntos_totales'])*100 : 0);
            $tipo = $row['tipo'] === 'tarea' ? 'tarea' : ($row['tipo'] === 'examen' ? 'examen' : 'cotidiano');
            $sumas[$tipo] += $nota;
            $cantidades[$tipo]++;
        }
        $total = 0.0;
        if (isset($rows[0])) {
            $pesos = ['cotidiano'=>(float)$rows[0]['peso_cotidiano'],'tarea'=>(float)$rows[0]['peso_tareas'],'examen'=>(float)$rows[0]['peso_examenes']];
            foreach ($cantidades as $tipo=>$cantidad) {
                $promedioTipo = $cantidad ? $sumas[$tipo]/$cantidad : 0;
                $total += $promedioTipo * $pesos[$tipo] / 100;
            }
        }
        return ['promedio' => $total, 'detalle' => $rows];
    }

    public function dashboard(): array
    {
        $usuarioId = (int)$_SESSION['usuario_id'];
        $ausencias = $this->db->prepare('SELECT e.id,e.nombre,e.apellidos,g.nombre AS grupo_nombre,(SUM(a.estado="ausente") + FLOOR(SUM(a.estado="tardia")/3)) AS ausencias,MAX(CASE WHEN a.estado="ausente" THEN a.fecha END) AS ultima FROM asistencias a JOIN estudiantes e ON e.id=a.estudiante_id JOIN grupos g ON g.id=a.grupo_id JOIN usuarios u ON u.id=g.usuario_id WHERE u.id=? GROUP BY e.id,e.nombre,e.apellidos,g.nombre HAVING (SUM(a.estado="ausente") + FLOOR(SUM(a.estado="tardia")/3))>=3 ORDER BY ausencias DESC');
        $ausencias->execute([$usuarioId]);
        $pendientes = $this->db->prepare('SELECT e.id,e.nombre,e.apellidos,g.nombre AS grupo_nombre,ev.titulo,ev.tipo,ev.fecha_entrega FROM calificaciones c JOIN estudiantes e ON e.id=c.estudiante_id JOIN evaluaciones ev ON ev.id=c.evaluacion_id JOIN grupos g ON g.id=ev.grupo_id WHERE g.usuario_id=? AND c.estado="pendiente" ORDER BY ev.fecha_entrega');
        $pendientes->execute([$usuarioId]);
        $grupos = $this->grupos($usuarioId);
        $countEstudiantes = $this->db->prepare('SELECT COUNT(*) FROM estudiantes e JOIN grupos g ON g.id=e.grupo_id WHERE g.usuario_id=? AND e.estado="activo"');
        $countEstudiantes->execute([$usuarioId]);
        return [
            'ausencias' => $ausencias->fetchAll(),
            'pendientes' => $pendientes->fetchAll(),
            'grupos' => count($grupos),
            'estudiantes' => (int)$countEstudiantes->fetchColumn(),
        ];
    }

    public function crearAlerta(int $estudianteId, int $grupoId, string $tipo): void
    {
        $statement = $this->db->prepare('INSERT INTO alertas (estudiante_id,grupo_id,tipo) VALUES (?,?,?)');
        $statement->execute([$estudianteId,$grupoId,$tipo]);
    }

    public function alertasEstudiante(int $estudianteId): array
    {
        $statement = $this->db->prepare('SELECT * FROM alertas WHERE estudiante_id=? ORDER BY creado_en DESC');
        $statement->execute([$estudianteId]);
        return $statement->fetchAll();
    }

    public function reporteNotas(int $grupoId): array
    {
        $statement = $this->db->prepare('SELECT e.apellidos,e.nombre,ev.titulo,ev.tipo,c.puntos_obtenidos,c.nota_personalizada,c.estado,c.observaciones FROM estudiantes e LEFT JOIN calificaciones c ON c.estudiante_id=e.id LEFT JOIN evaluaciones ev ON ev.id=c.evaluacion_id WHERE e.grupo_id=? AND e.estado="activo" ORDER BY e.apellidos,e.nombre,ev.fecha_entrega');
        $statement->execute([$grupoId]);
        return $statement->fetchAll();
    }
}
