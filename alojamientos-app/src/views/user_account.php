<?php
session_start();
require_once '../controllers/UserController.php';

$userController = new UserController();
$userId = $_SESSION['user_id'] ?? null;

if (!$userId) {
    header('Location: login.php');
    exit();
}

$alojamientos = $userController->showAccount($userId);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../assets/style.css">
    <title>Cuenta de Usuario</title>
</head>
<body>
    <div class="container">
        <h1>Bienvenido a tu Cuenta</h1>
        <h2>Alojamientos Seleccionados</h2>
        <ul>
            <?php foreach ($alojamientos as $alojamiento): ?>
                <li>
                    <?php echo htmlspecialchars($alojamiento['name']); ?>
                    <form action="../controllers/UserController.php" method="POST" style="display:inline;">
                        <input type="hidden" name="alojamiento_id" value="<?php echo $alojamiento['id']; ?>">
                        <button type="submit" name="delete" onclick="return confirm('¿Estás seguro de que deseas eliminar este alojamiento?');">Eliminar</button>
                    </form>
                </li>
            <?php endforeach; ?>
        </ul>
        <a href="landing.php">Volver a la Página Principal</a>
    </div>
</body>
</html>