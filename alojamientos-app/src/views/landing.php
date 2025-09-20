<?php
require_once '../config/database.php';
require_once '../models/Alojamiento.php';

$db = new Database();
$conn = $db->getConnection();

$alojamientoModel = new Alojamiento($conn);
$alojamientos = $alojamientoModel->getAllAlojamientos();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Alojamientos</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
    <header>
        <h1>Bienvenido a la Página de Alojamientos</h1>
        <nav>
            <a href="login.php">Iniciar Sesión</a>
            <a href="register.php">Crear Cuenta</a>
        </nav>
    </header>
    <main>
        <h2>Alojamientos Disponibles</h2>
        <div class="alojamientos-list">
            <?php foreach ($alojamientos as $alojamiento): ?>
                <div class="alojamiento-item">
                    <h3><?php echo htmlspecialchars($alojamiento['name']); ?></h3>
                    <p><?php echo htmlspecialchars($alojamiento['description']); ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </main>
    <footer>
        <p>&copy; <?php echo date("Y"); ?> Alojamientos App</p>
    </footer>
</body>
</html>