<?php
final class DashboardController
{
    public function index(): void
    {
        require_login();
        $data = (new AcademicModel())->dashboard();
        View::render('dashboard/index', array_merge($data, ['title'=>'Inicio','heroTitle'=>'Dashboard General','heroSubtitle'=>'Resumen académico del periodo']));
    }
}
