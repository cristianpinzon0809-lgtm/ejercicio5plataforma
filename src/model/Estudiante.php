<?php

namespace model;

class estudiante extends Persona {
private array $materias = [];

public function getRol(): string {
    return 'Estudiante';
}
public function inscripcionesMateria(string $materia): void {
    if (!isset($this->materias[$materia])) {
        $this->materias[$materia] = [];
    }
}
public function registrarNotas(string $materia, array $notas): bool {
    if (count($notas) < 3) {
        return false;
    }
    $this->inscripcionesMateria($materia);
    $this->materias[$materia] = $notas;
    return true;
}
public function promedioMateria(string $materia):float
{
    if (empty($this->materias[$materia])){
        return 0.0;
    }

    return array_sum($this->materias[$materia])/ count($this->materias[$materia]);
}
public function promedioGeneral() : float{
    $sumaPromedios= 0.0;
    $materiasConNotas = 0;

    foreach ($this->materias as $materia =>$notas){
        if (! empty($notas)){
            $sumaPromedios += $this->promedioMateria($materia);
            $materiasConNotas++;
        }
    }
    return $materiasConNotas > 0 ? $sumaPromedios /$materiasConNotas : 0.0;
}

public function mostrarInformacion(): string {
    $detallesMaterias = [];
    foreach ($this-> materias as $materia => $notas) {
        $listaDeNotas = implode(',', $notas);
        $promedio =number_format($this->promedioMateria($materia), 2);
        $detallesMaterias[] = "{$materia} [Notas: {$listaDeNotas} | Promedio: {$promedio}]";

    }

    $materiasTexto = !empty($detallesMaterias) ? implode (';', $detallesMaterias) : 'No tiene materias';

    return "Estudiante:" . $this->getNombre()
    
    
    . "| Documento:" . $this->getDocumento()
    ."| CorreoElectronico:" . $this->getCorreoElectronico()
    ."| Materias:" . $materiasTexto
    ."| Promedio General:" . number_format($this->promedioGeneral(), 2);
    }

}