<?php
final class EstudiantesController
{
    public function index(): void
    {
        require_login();
        $model = new AcademicModel();
        $grupoId = (int)($_GET['grupo'] ?? 0);
        View::render('estudiantes/index', [
            'title'=>'Estudiantes','heroTitle'=>'Estudiantes','heroSubtitle'=>'Matrícula y fichas estudiantiles',
            'grupos'=>$model->grupos((int)$_SESSION['usuario_id']),
            'estudiantes'=>$model->estudiantes($grupoId),
            'grupoId'=>$grupoId,
        ]);
    }

    public function editar(): void
    {
        require_login();
        $model = new AcademicModel();
        $id = (int)($_GET['id'] ?? 0);
        $estudiante = $id ? $model->estudiante($id) : null;
        View::render('estudiantes/form', [
            'title'=>'Formulario de estudiante','heroTitle'=>'Formulario de estudiante',
            'grupos'=>$model->grupos((int)$_SESSION['usuario_id']),
            'estudiante'=>$estudiante,
        ]);
    }

    public function guardar(): void
    {
        require_login();
        try {
            (new AcademicModel())->guardarEstudiante($_POST);
            flash('success','Estudiante guardado correctamente.');
        } catch (Throwable $exception) {
            flash('error',$exception->getMessage());
        }
        header('Location: index.php?route=estudiantes');
        exit;
    }

    public function eliminar(): void
    {
        require_login();
        (new AcademicModel())->eliminarEstudiante((int)($_POST['id'] ?? 0));
        flash('success','Estudiante eliminado por borrado lógico.');
        header('Location: index.php?route=estudiantes');
        exit;
    }

    public function ficha(): void
    {
        require_login();
        $model = new AcademicModel();
        $id = (int)($_GET['id'] ?? 0);
        $estudiante = $model->estudiante($id);
        if (!$estudiante) {
            http_response_code(404);
            View::render('errors/error',['title'=>'No encontrado','message'=>'El estudiante no existe.','heroTitle'=>'Error']);
            return;
        }
        View::render('estudiantes/ficha', [
            'title'=>'Ficha de estudiante','heroTitle'=>'Ficha de estudiante',
            'estudiante'=>$estudiante,
            'promedio'=>$model->promedioEstudiante($id),
            'asistencias'=>$model->historialAsistencia(0,$id),
            'alertas'=>$model->alertasEstudiante($id),
        ]);
    }

    public function alerta(): void
    {
        require_login();
        $model = new AcademicModel();
        $id = (int)($_POST['estudiante_id'] ?? 0);
        $grupoId = (int)($_POST['grupo_id'] ?? 0);
        $tipo = ($_POST['tipo'] ?? 'nota_incompleta') === 'ausencias' ? 'ausencias' : 'nota_incompleta';
        $model->crearAlerta($id,$grupoId,$tipo);
        flash('success','Alerta registrada en el historial.');
        header('Location: index.php?route=ficha&id=' . $id);
        exit;
    }
}
