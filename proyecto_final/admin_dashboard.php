<?php
require_once __DIR__ . '/config/db.php';
session_start();

// Solo admins
if (!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] != 1) {
    die("Acceso denegado.");
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Panel Admin</title>
<link rel="stylesheet" href="/css/admin.css">
</head>
<body>
<div class="admin-container">

  <h1>Panel de Administración</h1>   <!-- Buscador -->
  <div class="search-bar">
    <input type="text" id="searchInput" placeholder="Buscar usuarios o posts...">
  </div>

  <!-- Pestañas -->
  <div class="tabs">
    <button class="tab-btn active" data-tab="users-tab">Usuarios</button>
    <button class="tab-btn" data-tab="posts-tab">Posts</button>
    <a class="tab-btn" href="/dashboard.php">Regresar</a>
  </div>

  <!-- Usuarios -->
  <div id="users-tab" class="tab-content active">
    <h2>Usuarios</h2>
    <table id="users-table">
      <thead>
        <tr>
          <th>ID</th>
          <th>Nombre</th>
          <th>Email</th>
          <th>Admin</th>
          <th>Baneado</th>
          <th>Acciones</th>
        </tr>
      </thead>
      <tbody>
        <?php
        $stmt = $pdo->query("SELECT id, name, last_name, email, is_admin, banned FROM users ORDER BY id ASC");
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)): ?>
        <tr data-userid="<?= $row['id'] ?>">
          <td><?= $row['id'] ?></td>
          <td><?= htmlspecialchars($row['name'].' '.$row['last_name']) ?></td>
          <td><?= htmlspecialchars($row['email']) ?></td>
          <td><?= $row['is_admin'] ? 'Sí' : 'No' ?></td>
          <td><?= $row['banned'] ? 'Sí' : 'No' ?></td>
          <td>
            <?php if(!$row['is_admin']): ?>
              <button class="make-admin-btn">Hacer Admin</button>
            <?php else: ?>
              <button class="remove-admin-btn">Quitar Admin</button>
            <?php endif; ?>
            <button class="ban-btn"><?= $row['banned'] ? 'Desbanear' : 'Banear' ?></button>
          </td>
        </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>

  <!-- Posts -->
  <div id="posts-tab" class="tab-content">
    <h2>Posts</h2>
    <table id="posts-table">
      <thead>
        <tr>
          <th>ID</th>
          <th>Autor</th>
          <th>Contenido</th>
          <th>Fecha</th>
          <th>Acciones</th>
        </tr>
      </thead>
      <tbody>
        <?php
        $stmt = $pdo->query("
          SELECT posts.id, users.name, users.last_name, posts.content, posts.created_at 
          FROM posts 
          JOIN users ON posts.user_id = users.id
          ORDER BY posts.id DESC
        ");
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)): ?>
        <tr data-postid="<?= $row['id'] ?>">
          <td><?= $row['id'] ?></td>
          <td><?= htmlspecialchars($row['name'].' '.$row['last_name']) ?></td>
          <td><?= htmlspecialchars(substr($row['content'], 0, 50)) ?>...</td>
          <td><?= htmlspecialchars($row['created_at']) ?></td>
          <td><button class="delete-post-btn">Eliminar</button></td>
        </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>

</div>

<script>
const tabs = document.querySelectorAll('.tab-btn');
const contents = document.querySelectorAll('.tab-content');

tabs.forEach(btn => {
  btn.addEventListener('click', () => {
    tabs.forEach(b => b.classList.remove('active'));
    contents.forEach(c => c.classList.remove('active'));
    btn.classList.add('active');
    document.getElementById(btn.dataset.tab).classList.add('active');
  });
});

// Buscador
const searchInput = document.getElementById('searchInput');
searchInput.addEventListener('input', () => {
  const query = searchInput.value.toLowerCase();

  // Filtrar usuarios
  document.querySelectorAll('#users-table tbody tr').forEach(row => {
    const text = row.innerText.toLowerCase();
    row.style.display = text.includes(query) ? '' : 'none';
  });

  // Filtrar posts
  document.querySelectorAll('#posts-table tbody tr').forEach(row => {
    const text = row.innerText.toLowerCase();
    row.style.display = text.includes(query) ? '' : 'none';
  });
});
</script>

<script src="/js/admin.js"></script>
</body>
</html>
