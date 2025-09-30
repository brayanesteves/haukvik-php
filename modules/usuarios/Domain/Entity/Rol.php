<?php

require_once 'src/Domain/Shared/Entity/Entity.php';

class Rol extends Entity {
    private string $nombre;
    private string $descripcion;

    public function __construct($id, string $nombre, string $descripcion) {
        parent::__construct($id);
        $this->nombre = $nombre;
        $this->descripcion = $descripcion;
    }

    public function getNombre(): string { return $this->nombre; }
    public function getDescripcion(): string { return $this->descripcion; }
}