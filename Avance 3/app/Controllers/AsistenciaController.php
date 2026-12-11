<?php
final class AsistenciaController
{
    public function index(): void
    {
        require_login();
        $model = new AcademicModel();
        $grupoId = (int)($_GET['grupo'] ?? 0);
        $fecha = (string)($_GET['fecha'] ?? date('Y-m-d'));
        $grupos = $model->grupos((int)$_SESSION['usuario_id']);
        if (!$grupoId && $grupos) { $grupoId = (int)$grupos[0]['id']; }
        $grupo = $grupoId ? $model->grupo($grupoId,(int)$_SESSION['usuario_id']) : null;
        View::render('asistencia/index', [
            'title'=>'Asistencia','heroTitle'=>'Pasar lista','heroSubtitle'=>'Registro diario por grupo',
            'grupos'=>$grupos,'grupo'=>$grupo,'grupoId'=>$grupoId,'fecha'=>$fecha,
            'lista'=>$grupoId ? $model->asistencia($grupoId,$fecha) : [],
            'historial'=>$model->historialAsistencia($grupoId),
        ]);
    }

    public function guardar(): void
    {
        require_login();
        $grupoId = (int)($_POST['grupo_id'] ?? 0);
        $fecha = (string)($_POST['fecha'] ?? date('Y-m-d'));
        try {
            (new AcademicModel())->guardarAsistencia($grupoId,$fecha,$_POST['estado'] ?? [],$_POST['observacion'] ?? []);
            flash('success','Asistencia guardada correctamente.');
        } catch (Throwable $exception) {
            flash('error',$exception->getMessage());
        }
        header('Location: index.php?route=asistencia&grupo=' . $grupoId . '&fecha=' . urlencode($fecha));
        exit;
    }
}
