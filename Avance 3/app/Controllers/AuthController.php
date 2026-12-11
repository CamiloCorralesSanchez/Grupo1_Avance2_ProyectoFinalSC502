<?php
final class AuthController
{
    public function login(): void
    {
        View::render('auth/login', ['title'=>'Iniciar sesión','heroTitle'=>'Acceso']);
    }

    public function authenticate(): void
    {
        $email = trim((string)($_POST['email'] ?? ''));
        $password = (string)($_POST['password'] ?? '');
        $user = (new AuthenticationModel())->authenticate($email, $password);
        if (!$user) {
            flash('error', 'Credenciales incorrectas.');
            header('Location: index.php?route=login');
            exit;
        }
        session_regenerate_id(true);
        $_SESSION['usuario_id'] = (int)$user['id'];
        $_SESSION['usuario_nombre'] = $user['nombre'];
        header('Location: index.php?route=dashboard');
        exit;
    }

    public function logout(): void
    {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time()-42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
        }
        session_destroy();
        header('Location: index.php?route=login');
        exit;
    }
}
