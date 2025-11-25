<?php
require_once 'db_calendario.php';

// --- AGREGAR TAREA ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['agregar'])) {
    $titulo = trim($_POST['titulo']);
    $descripcion = trim($_POST['descripcion']);
    $fecha = $_POST['fecha'];

    if ($titulo && $fecha) {
        $stmt = $pdo->prepare("INSERT INTO tareas (titulo, descripcion, fecha) VALUES (:titulo, :descripcion, :fecha)");
        $stmt->execute([':titulo' => $titulo, ':descripcion' => $descripcion, ':fecha' => $fecha]);
        $mensaje = "<p style='color:green;'>✅ Tarea agregada correctamente.</p>";
    } else {
        $mensaje = "<p style='color:red;'>⚠️ Completá el título y la fecha.</p>";
    }
}

// --- ELIMINAR TAREA ---
if (isset($_POST['eliminar_id'])) {
    $id = $_POST['eliminar_id'];
    $stmt = $pdo->prepare("DELETE FROM tareas WHERE id_tarea = :id");
    $stmt->execute([':id' => $id]);
    $mensaje = "<p style='color:orange;'>🗑️ Tarea eliminada correctamente.</p>";
}

// --- LISTAR TAREAS ---
$stmt = $pdo->query("SELECT * FROM tareas ORDER BY fecha ASC");
$tareas = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>📆 Calendario de Tareas</title>
<style>
    body { font-family: Arial; background: #f4f4f9; margin: 40px; }
    h1 { color: #333; }
    form { background: #fff; padding: 15px; border-radius: 10px; width: 400px; margin-bottom: 30px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
    input, textarea, button { width: 100%; margin: 5px 0; padding: 8px; border: 1px solid #ccc; border-radius: 5px; }
    button { background: #007BFF; color: white; cursor: pointer; }
    button:hover { background: #0056b3; }
    table { width: 100%; border-collapse: collapse; background: white; border-radius: 8px; overflow: hidden; }
    th, td { padding: 10px; border-bottom: 1px solid #ddd; text-align: left; }
    th { background: #007BFF; color: white; }
    .eliminar-btn { background: #e53935; color: white; border: none; padding: 6px 10px; border-radius: 4px; cursor: pointer; }
    .eliminar-btn:hover { background: #b71c1c; }
</style>
</head>
<body>

<h1>📅 Calendario de Tareas</h1>
<?php if (isset($mensaje)) echo $mensaje; ?>

<!-- Formulario para agregar -->
<form method="POST">
    <h3>Agregar nueva tarea</h3>
    <label>Título:</label>
    <input type="text" name="titulo" required>

    <label>Descripción:</label>
    <textarea name="descripcion" rows="3"></textarea>

    <label>Fecha:</label>
    <input type="date" name="fecha" required>

    <button type="submit" name="agregar">Agregar tarea</button>
</form>

<!-- Tabla de tareas -->
<h3>Lista de tareas</h3>
<table>
    <tr>
        <th>ID</th>
        <th>Título</th>
        <th>Descripción</th>
        <th>Fecha</th>
        <th>Acciones</th>
    </tr>
    <?php if (count($tareas) === 0): ?>
        <tr><td colspan="5" style="text-align:center;">No hay tareas registradas.</td></tr>
    <?php else: ?>
        <?php foreach ($tareas as $t): ?>
        <tr>
            <td><?= $t['id_tarea'] ?></td>
            <td><?= htmlspecialchars($t['titulo']) ?></td>
            <td><?= htmlspecialchars($t['descripcion']) ?></td>
            <td><?= htmlspecialchars($t['fecha']) ?></td>
            <td>
                <form method="POST" style="display:inline;">
                    <input type="hidden" name="eliminar_id" value="<?= $t['id_tarea'] ?>">
                    <button class="eliminar-btn" onclick="return confirm('¿Eliminar esta tarea?')">Eliminar</button>
                </form>
            </td>
        </tr>
        <?php endforeach; ?>
    <?php endif; ?>
</table>

</body>
</html>
