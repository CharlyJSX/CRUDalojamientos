<?php
require_once '../models/Alojamiento.php';

session_start();

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header('Location: ../views/login.php');
    exit();
}

$alojamientoModel = new Alojamiento();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add'])) {
    $name = $_POST['name'];
    $description = $_POST['description'];
    
    if (!empty($name) && !empty($description)) {
        $alojamientoModel->createAlojamiento($name, $description);
        $message = "Alojamiento agregado exitosamente.";
    } else {
        $message = "Por favor, complete todos los campos.";
    }
}

$alojamientos = $alojamientoModel->getAllAlojamientos();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../assets/style.css">
    <title>Panel de Administración</title>
</head>
<body>
    <h1>Panel de Administración</h1>
    
    <?php if (isset($message)): ?>
        <p><?php echo $message; ?></p>
    <?php endif; ?>

    <h2>Agregar Nuevo Alojamiento</h2>
    <form method="POST" action="">
        <label for="name">Nombre:</label>
        <input type="text" name="name" id="name" required>
        
        <label for="description">Descripción:</label>
        <textarea name="description" id="description" required></textarea>
        
        <button type="submit" name="add">Agregar Alojamiento</button>
    </form>

    <h2>Alojamientos Existentes</h2>
    <ul>
        <?php foreach ($alojamientos as $alojamiento): ?>
            <li><?php echo htmlspecialchars($alojamiento['name']); ?> - <?php echo htmlspecialchars($alojamiento['description']); ?></li>
        <?php endforeach; ?>
    </ul>

    <a href="../views/user_account.php">Volver a la cuenta de usuario</a>
</body>
</html>