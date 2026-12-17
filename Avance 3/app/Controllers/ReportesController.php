<?php

final class ReportesController
{
    public function index(): void
    {
        require_login();

        $model = new AcademicModel();
        $usuarioId = (int)$_SESSION['usuario_id'];

        $grupos = $model->grupos($usuarioId);

        $grupoId = (int)($_GET['grupo'] ?? 0);
        $tipo = $_GET['tipo'] ?? 'notas';

        if (!in_array($tipo, ['notas', 'asistencia'], true)) {
            $tipo = 'notas';
        }

        $ids = array_map('intval', array_column($grupos, 'id'));

        if (!in_array($grupoId, $ids, true)) {
            $grupoId = (int)($grupos[0]['id'] ?? 0);
        }

        $registros = [];

        if ($grupoId > 0) {

            if ($tipo === 'asistencia') {
                $registros = $model->historialAsistencia($grupoId);
            } else {
                $registros = $model->reporteNotas($grupoId);
            }
        }

        View::render('reportes/index', [
            'title' => 'Reportes',
            'heroTitle' => 'Reportes',
            'heroSubtitle' => 'Consulta de información académica',
            'grupos' => $grupos,
            'grupoId' => $grupoId,
            'tipo' => $tipo,
            'registros' => $registros
        ]);
    }
}
