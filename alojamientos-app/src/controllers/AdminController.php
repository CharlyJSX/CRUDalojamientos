<?php

class AdminController {
    private $alojamientoModel;

    public function __construct() {
        require_once '../models/Alojamiento.php';
        $this->alojamientoModel = new Alojamiento();
    }

    public function showAdminPanel() {
        require_once '../views/admin_panel.php';
    }

    public function addAlojamiento($name, $description) {
        if (!empty($name) && !empty($description)) {
            $this->alojamientoModel->createAlojamiento($name, $description);
            header("Location: /admin_panel.php?success=1");
        } else {
            header("Location: /admin_panel.php?error=1");
        }
    }
}