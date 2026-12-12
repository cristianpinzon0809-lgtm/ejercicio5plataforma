<?php

namespace model;

abstract class persona {
    private $nombre;
    private $documento;
    private $correoElectronico;

    public function __construct($nombre, $documento, $correoElectronico) {
        $this->nombre = $nombre;
        $this->documento = $documento;
        $this->correoElectronico = $correoElectronico;
    }

    public function getNombre() {
        return $this->nombre;
    }

    public function getDocumento(){
        return $this->documento;
    }

    public function getCorreoElectronico() {
        return $this->correoElectronico;
    }
    public function setNombre($nombre){
        $this->nombre = $nombre;
    }

    public function setDocumento($documento){
        $this->documento= $documento;
    }

    public function setcorreoElectronico($correoElectronico){
        $this->correoElectronico = $correoElectronico;
    }

    abstract public function getRol(): string;
    }