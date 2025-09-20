<?php

class UserController {
    private $userModel;
    private $alojamientoModel;

    public function __construct($userModel, $alojamientoModel) {
        $this->userModel = $userModel;
        $this->alojamientoModel = $alojamientoModel;
    }

    public function showAccount($userId) {
        $user = $this->userModel->getUserById($userId);
        $alojamientos = $this->alojamientoModel->getAllAlojamientosByUserId($userId);
        include '../views/user_account.php';
    }

    public function deleteAlojamiento($alojamientoId, $userId) {
        $this->alojamientoModel->deleteAlojamiento($alojamientoId);
        $this->showAccount($userId);
    }
}