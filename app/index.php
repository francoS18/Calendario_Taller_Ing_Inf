<?php
$host = getenv('DB_HOST') ?: 'db';
$dbname = getenv('DB_NAME') ?: 'calendario_db';
$user = getenv('DB_USER') ?: 'admin';
$pass = getenv('DB_PASSWORD') ?: 'admin';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
} catch (PDOException $e) {
    die('Error de conexion a la base de datos: ' . htmlspecialchars($e->getMessage()));
}

function redirect_home(): void {
    header('Location: index.php');
    exit;
}

$action = $_GET['action'] ?? 'list';
$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titulo = trim($_POST['titulo'] ?? '');
    $fecha = $_POST['fecha'] ?? '';
    $hora = $_POST['hora'] ?? '';
    $descripcion = trim($_POST['descripcion'] ?? '');

    if ($titulo === '' || $fecha === '' || $hora === '') {
        $error = 'Completa titulo, fecha y hora.';
    } else {
        if (isset($_POST['crear'])) {
            $stmt = $pdo->prepare('INSERT INTO recordatorios (titulo, descripcion, fecha, hora) VALUES (?, ?, ?, ?)');
            $stmt->execute([$titulo, $descripcion, $fecha, $hora]);
            redirect_home();
        }

        if (isset($_POST['actualizar'])) {
            $postId = (int) ($_POST['id'] ?? 0);
            $stmt = $pdo->prepare('UPDATE recordatorios SET titulo = ?, descripcion = ?, fecha = ?, hora = ? WHERE id = ?');
            $stmt->execute([$titulo, $descripcion, $fecha, $hora, $postId]);
            redirect_home();
        }
    }
}

if ($action === 'delete' && $id > 0) {
    $stmt = $pdo->prepare('DELETE FROM recordatorios WHERE id = ?');
    $stmt->execute([$id]);
    redirect_home();
}

$editReminder = null;
if ($action === 'edit' && $id > 0) {
    $stmt = $pdo->prepare('SELECT * FROM recordatorios WHERE id = ?');
    $stmt->execute([$id]);
    $editReminder = $stmt->fetch();
}

$recordatorios = $pdo->query('SELECT * FROM recordatorios ORDER BY fecha ASC, hora ASC')->fetchAll();
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Calendario de Recordatorios</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
<header>
    <h1>Calendarios de Recordatorio</h1>
</header>
<main>
    <nav>
        <a href="index.php">Leer recordatorio</a>
        <a href="index.php?action=create">Crear recordatorio</a>
    </nav>

    <?php if ($action === 'create' || $editReminder): ?>
        <section class="card">
            <h2><?= $editReminder ? 'Modificar recordatorio' : 'Crear recordatorio' ?></h2>
            <?php if ($error): ?><p class="error"><?= htmlspecialchars($error) ?></p><?php endif; ?>
            <form method="post">
                <?php if ($editReminder): ?>
                    <input type="hidden" name="id" value="<?= (int) $editReminder['id'] ?>">
                <?php endif; ?>

                <label for="titulo">Titulo</label>
                <input id="titulo" name="titulo" placeholder="Titulo del recordatorio" required value="<?= htmlspecialchars($editReminder['titulo'] ?? '') ?>">

                <label for="fecha">Fecha</label>
                <input id="fecha" name="fecha" type="date" required value="<?= htmlspecialchars($editReminder['fecha'] ?? '') ?>">

                <label for="hora">Hora</label>
                <input id="hora" name="hora" type="time" required value="<?= htmlspecialchars(substr($editReminder['hora'] ?? '', 0, 5)) ?>">

                <label for="descripcion">Descripcion</label>
                <textarea id="descripcion" name="descripcion" placeholder="Descripcion del recordatorio"><?= htmlspecialchars($editReminder['descripcion'] ?? '') ?></textarea>

                <br><br>
                <?php if ($editReminder): ?>
                    <button class="btn" name="actualizar" type="submit">Actualizar</button>
                    <a class="btn btn-secondary" href="index.php">Cancelar</a>
                <?php else: ?>
                    <button class="btn" name="crear" type="submit">Guardar</button>
                <?php endif; ?>
            </form>
        </section>
    <?php endif; ?>

    <section class="card">
        <h2>Listado de recordatorios</h2>
        <?php if (count($recordatorios) === 0): ?>
            <p class="empty">No hay recordatorios registrados.</p>
        <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>Fecha</th>
                        <th>Hora</th>
                        <th>Titulo</th>
                        <th>Descripción</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($recordatorios as $r): ?>
                        <tr>
                            <td><?= htmlspecialchars($r['fecha']) ?></td>
                            <td><?= htmlspecialchars(substr($r['hora'], 0, 5)) ?></td>
                            <td><?= htmlspecialchars($r['titulo']) ?></td>
                            <td><?= htmlspecialchars($r['descripcion']) ?></td>
                            <td class="actions">
                                <a class="btn btn-secondary" href="index.php?action=edit&id=<?= (int) $r['id'] ?>">Modificar</a>
                                <a class="btn btn-danger" href="index.php?action=delete&id=<?= (int) $r['id'] ?>" onclick="return confirm('¿Borrar este recordatorio?')">Borrar</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </section>
</main>
</body>
</html>
