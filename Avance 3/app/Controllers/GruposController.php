<?php

final class GruposController
{
    public function index(): void
    {
        require_login();

        $model = new AcademicModel();
        $usuarioId = (int)$_SESSION['usuario_id'];

        View::render('grupos/index', [
            'title' => 'Grupos',
            'heroTitle' => 'Grupos',
            'heroSubtitle' => 'Administración de grupos',
            'grupos' => $model->grupos($usuarioId),
            'grupo' => $model->grupo(
                (int)($_GET['id'] ?? 0),
                $usuarioId
            )
        ]);
    }

    public function guardar(): void
    {
        require_login();

        try {
            $data = $_POST;

            foreach (['nombre', 'materia', 'periodo'] as $campo) {
                if (empty(trim($data[$campo] ?? ''))) {
                    throw new InvalidArgumentException(
                        'Complete todos los campos.'
                    );
                }

                $data[$campo] = trim($data[$campo]);
            }

            $total = 0;

            foreach (
                [
                    'peso_cotidiano',
                    'peso_tareas',
                    'peso_examenes'
                ] as $campo
            ) {

                $peso = $data[$campo] ?? '';

                if (
                    !is_numeric($peso) ||
                    $peso < 0 || $peso > 100
                ) {
                    throw new InvalidArgumentException(
                        'Los porcentajes deben estar entre 0 y 100.'
                    );
                }

                $total += (float)$peso;
            }

            if (abs($total - 100) > 0.00001) {
                throw new InvalidArgumentException(
                    'Los porcentajes deben sumar 100%.'
                );
            }

            $model = new AcademicModel();

            $model->guardarGrupo(
                $data,
                (int)$_SESSION['usuario_id']
            );

            flash('success', 'Grupo guardado correctamente.');
        } catch (Throwable $exception) {

            flash('error', $exception->getMessage());
        }

        header('Location: index.php?route=grupos');
        exit;
    }

    public function eliminar(): void
    {
        require_login();

        $model = new AcademicModel();

        $model->eliminarGrupo(
            (int)($_POST['id'] ?? 0),
            (int)$_SESSION['usuario_id']
        );

        flash('success', 'Grupo eliminado correctamente.');

        header('Location: index.php?route=grupos');
        exit;
    }
}
