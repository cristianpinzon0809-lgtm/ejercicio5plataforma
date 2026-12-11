<?php

namespace model;

class PersonalAdministrativo extends Persona
{
    private string $cargo;
    private string $dependencia;

    public function __construct(
        $nombre,
        $documento,
        $correo,
        $cargo,
        $dependencia
    ) {
        parent::__construct($nombre, $documento, $correo);
        $this->cargo = $cargo;
        $this->dependencia = $dependencia;
    }
    public function getRol(): string{
        return "Personal Administrativo";
    }
    public function getCargo(): string {
        return $this->cargo;
    }
    public function getDependecia(): string {
        return $this->dependencia;
    }
    public function mostrarInformacion(): string{

        return "PersonalAdministrativo:" . $this->getNombre()
        . " | Documento:" . $this->getDocumento()
        . " | Correo: " . $this->getCorreoElectronico()
        . " | Cargo:" . $this->getCargo()
        . " | Dependecia" . $this-> getDependecia();

    }
}