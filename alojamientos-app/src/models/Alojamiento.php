<?php

class Alojamiento {
    private $id;
    private $name;
    private $description;

    public function __construct($id, $name, $description) {
        $this->id = $id;
        $this->name = $name;
        $this->description = $description;
    }

    public function getId() {
        return $this->id;
    }

    public function getName() {
        return $this->name;
    }

    public function getDescription() {
        return $this->description;
    }

    public static function createAlojamiento($name, $description) {
        // Code to insert a new alojamiento into the database
    }

    public static function getAllAlojamientos() {
        // Code to fetch all alojamientos from the database
    }

    public static function deleteAlojamiento($id) {
        // Code to delete an alojamiento from the database by id
    }
}