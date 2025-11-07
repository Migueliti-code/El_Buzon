<?php
require_once __DIR__ . '/../config/db.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 1. Obtener datos del formulario
$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';
$csrf_token = $_POST['csrf_token'] ?? '';

// 2. Validar campos y CSRF
if (empty($email) || empty($password) || $csrf_token !== ($_SESSION['csrf_token'] ?? '')) {
    $_SESSION['message'] = "Solicitud inválida.";
    $_SESSION['message_type'] = 'error';
    header('Location: /../index.php');
    exit;
}

// 3. Buscar usuario por email (ahora incluye 'banned')
$stmt = $pdo->prepare("
    SELECT id, name, last_name, email, password_hash, is_admin, banned 
    FROM users 
    WHERE email = :email 
    LIMIT 1
");
$stmt->execute([':email' => $email]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

// 4. Validar existencia y contraseña
if (!$user || !password_verify($password, $user['password_hash'])) {
    $_SESSION['message'] = "Credenciales incorrectas.";
    $_SESSION['message_type'] = 'error';
    header('Location: /../index.php');
    exit;
}

// 5. Verificar si el usuario está baneado
if (!empty($user['banned']) && $user['banned'] == 1) {
    $_SESSION['message'] = "Tu cuenta ha sido baneada. Contacta con un administrador.";
    $_SESSION['message_type'] = 'error';
    header('Location: /../index.php?banned=1');
    exit;
}

// 6. Autenticación exitosa
session_regenerate_id(true);

if (isset($_SESSION['guest'])) {
    unset($_SESSION['guest']);
}

$_SESSION['user_id']    = $user['id'];
$_SESSION['name']       = $user['name'];
$_SESSION['last_name']  = $user['last_name'];
$_SESSION['email']      = $user['email'];
$_SESSION['is_admin']   = (bool)$user['is_admin'];
$_SESSION['role']       = $user['is_admin'] ? 'admin' : 'user';

// Redirigir al dashboard
header('Location: /../dashboard.php');
exit;
?>
