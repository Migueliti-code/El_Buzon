<?php
require_once __DIR__ . '/../config/db.php';
if (session_status() === PHP_SESSION_NONE) session_start();

// 🔒 Solo admins
if (!($_SESSION['is_admin'] ?? false)) {
    http_response_code(403);
    echo json_encode(['ok' => false, 'error' => 'Acceso denegado']);
    exit;
}

$email = trim($_POST['email'] ?? '');
$action = $_POST['action'] ?? '';

if (!$email || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(400);
    echo json_encode(['ok' => false, 'error' => 'Correo inválido']);
    exit;
}

// Buscar usuario
$stmt = $pdo->prepare("SELECT id, is_admin FROM users WHERE email=:email LIMIT 1");
$stmt->execute([':email' => $email]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    http_response_code(404);
    echo json_encode(['ok' => false, 'error' => 'Usuario no encontrado']);
    exit;
}

if ($action === 'make') {
    if ($user['is_admin']) {
        echo json_encode(['ok' => true, 'message' => 'El usuario ya es admin']);
        exit;
    }

    $update = $pdo->prepare("UPDATE users SET is_admin=1 WHERE id=:id LIMIT 1");
    $update->execute([':id' => $user['id']]);

    echo json_encode(['ok' => true, 'message' => 'Usuario convertido en admin']);
    exit;

} elseif ($action === 'remove') {
    // Verificar cantidad de administradores actuales
    $countAdmins = $pdo->query("SELECT COUNT(*) FROM users WHERE is_admin=1")->fetchColumn();

    if ($countAdmins <= 1) {
        http_response_code(400);
        echo json_encode(['ok' => false, 'error' => 'Debe haber al menos un administrador activo.']);
        exit;
    }

    if (!$user['is_admin']) {
        echo json_encode(['ok' => true, 'message' => 'El usuario no es admin']);
        exit;
    }

    $update = $pdo->prepare("UPDATE users SET is_admin=0 WHERE id=:id LIMIT 1");
    $update->execute([':id' => $user['id']]);

    echo json_encode(['ok' => true, 'message' => 'Se quitó el rol de administrador']);
    exit;
}

http_response_code(400);
echo json_encode(['ok' => false, 'error' => 'Acción inválida']);
exit;
