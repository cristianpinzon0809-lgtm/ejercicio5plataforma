<?php

namespace model;

class Docente extends Persona
{
    private  array $asignarMaterias = [];

    public function getRol(): string {
        return 'Docente';
    }

    public function asignarMaterias(string $materias): void
    {
        if (!in_array($materias, $this->asignarMaterias)) {
            $this->asignarMaterias[] = $materias;
        }
    }
    public function agregarCalificaciones(estudiante $estudiante, string $materias, array $notas): bool
    {
        $numeroMaterias = !empty($this->asignarMaterias) ? implode (',', $this->asignarMaterias) : 'No tiene materias asignadas';

        return "Docente: " . $this->getNombre()
        ." | Documento:" . $this->getDocumento()
        . " | Correo:" . $this->getCorreoElectronico()
        . " | Materias Asignadas:" . $numeroMaterias;
    }
}