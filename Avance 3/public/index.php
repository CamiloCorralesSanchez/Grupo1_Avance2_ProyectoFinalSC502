<?php
require_once __DIR__ . '/../app/bootstrap.php';
header('Content-Type: text/html; charset=UTF-8');
header('Cache-Control: no-store');

$router = new Router();
$router->add('GET','login','AuthController','login');
$router->add('POST','login','AuthController','authenticate');
$router->add('GET','logout','AuthController','logout');
$router->add('GET','dashboard','DashboardController','index');
$router->add('GET','asistencia','AsistenciaController','index');
$router->add('POST','asistencia-guardar','AsistenciaController','guardar');
// Estudiantes
$router->add('GET','estudiantes','EstudiantesController','index');
$router->add('GET','estudiante-editar','EstudiantesController','editar');
$router->add('GET','estudiante-form','EstudiantesController','editar');
$router->add('POST','estudiante-guardar','EstudiantesController','guardar');
$router->add('POST','estudiante-eliminar','EstudiantesController','eliminar');
$router->add('GET','ficha','EstudiantesController','ficha');
$router->add('POST','alerta','EstudiantesController','alerta');

// Grupos
$router->add('GET','grupos','GruposController','index');
$router->add('POST','grupo-guardar','GruposController','guardar');
$router->add('POST','grupo-eliminar','GruposController','eliminar');

// Reportes
$router->add('GET','reportes','ReportesController','index');

$route = $_GET['route'] ?? 'login';
try {
    if (!is_string($route)) {
        throw new InvalidArgumentException('Ruta inválida.');
    }
    $router->dispatch($_SERVER['REQUEST_METHOD'],$route);
} catch (Throwable $exception) {
    error_log('ProyectoFinal: ' . $exception->getMessage());
    http_response_code(500);
    View::render('errors/error',[
        'title'=>'No fue posible procesar la solicitud',
        'message'=>'Verifique XAMPP, la base de datos y la configuración de conexión.',
        'heroTitle'=>'Error',
    ]);
}
