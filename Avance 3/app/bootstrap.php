<?php
date_default_timezone_set('America/Costa_Rica');
session_start();

require_once __DIR__ . '/Core/helpers.php';
require_once __DIR__ . '/Core/Database.php';
require_once __DIR__ . '/Core/View.php';
require_once __DIR__ . '/Core/Router.php';
require_once __DIR__ . '/Models/AppModel.php';
require_once __DIR__ . '/Models/AuthenticationModel.php';
require_once __DIR__ . '/Models/AcademicModel.php';
require_once __DIR__ . '/Controllers/AuthController.php';
require_once __DIR__ . '/Controllers/DashboardController.php';
require_once __DIR__ . '/Controllers/AsistenciaController.php';
require_once __DIR__ . '/Controllers/EstudiantesController.php';
require_once __DIR__ . '/Controllers/GruposController.php';
require_once __DIR__ . '/Controllers/ReportesController.php';