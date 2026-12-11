<?php
final class NotasController
{
    public function index(): void
    {
        require_login();
        $model = new AcademicModel();
        $grupoId = (int)($_GET['grupo'] ?? 0);
        $grupos = $model->grupos((int)$_SESSION['usuario_id']);
        if (!$grupoId && $grupos) { $grupoId = (int)$grupos[0]['id']; }
        $evaluacionId = (int)($_GET['evaluacion'] ?? 0);
        $evaluaciones = $grupoId ? $model->evaluaciones($grupoId) : [];
        if (!$evaluacionId && $evaluaciones) { $evaluacionId = (int)$evaluaciones[0]['id']; }
        if ($evaluacionId) {
            $model->asegurarCalificaciones($evaluacionId,$grupoId);
        }
        View::render('notas/index', [
            'title'=>'Notas','heroTitle'=>'Notas y evaluaciones','heroSubtitle'=>'Registro de calificaciones',
            'grupos'=>$grupos,'grupoId'=>$grupoId,'evaluaciones'=>$evaluaciones,
            'evaluacionId'=>$evaluacionId,'calificaciones'=>$evaluacionId?$model->calificaciones($evaluacionId):[],
        ]);
    }

    public function crearEvaluacion(): void
    {
        require_login();
        try {
            (new AcademicModel())->guardarEvaluacion($_POST);
            flash('success','Evaluación creada.');
        } catch (Throwable $exception) {
            flash('error',$exception->getMessage());
        }
        header('Location: index.php?route=notas&grupo=' . (int)($_POST['grupo_id'] ?? 0));
        exit;
    }

    public function guardar(): void
    {
        require_login();
        $evaluacionId = (int)($_POST['evaluacion_id'] ?? 0);
        $grupoId = (int)($_POST['grupo_id'] ?? 0);
        try {
            (new AcademicModel())->guardarCalificaciones($evaluacionId,$_POST['puntos'] ?? [],$_POST['estado'] ?? [],$_POST['observacion'] ?? []);
            flash('success','Calificaciones guardadas.');
        } catch (Throwable $exception) {
            flash('error',$exception->getMessage());
        }
        header('Location: index.php?route=notas&grupo=' . $grupoId . '&evaluacion=' . $evaluacionId);
        exit;
    }
}
