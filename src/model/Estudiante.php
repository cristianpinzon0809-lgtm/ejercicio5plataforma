<?php

namespace model;

class estudiantes extends Persona {
private string $programa;
private int $semestre;
private array $notas = [];

public function __construct(
    $nombre,
    $documento,
    $correo,
    $programa,
    $semestre

) {
    parent::__construct($nombre, $documento, $correo);
    $this->programa = $programa;
    $this->semestre = $semestre;
}
public function getRol(): string
{
    return "estudiante";
}
}