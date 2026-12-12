<?php

namespace model;

class estudiante extends Persona {
private array $materias = [];

public function inscripcionesMateria(string $materias): void {
    if (!isset($this->materias[$materias])) {
        $this->materias[$materias] = [];
    }
}
public function registrarNotas(string $materias, array $notas): bool {
    if (count($notas) < 3) {
        return false;
    }
    $this->inscripciones($materias);
    $this->materias[$materias] = $notas;
    return true;
}
public function promedioMateria(string $materias):float
{
    if (empty($this->materias[$materias])){
        return 0.0;
    }

    return array_sum($this->materias[$materias])/ count($this->materias[$materias]);
}
public function promedioGeneral() : float{
    if (empty($this->materias)){
        return 0.0;
    }
    $sumaPromedio= 0.0;
    $materiasNotas = 0.0;

    foreach ($this->materias as $materias => $notas){
        if(!empty($notas)){
            $sumapromedio+= $this->promedioGeneral($materias);
            $materiasNotas++;
        }
    }
    return $materiasNotas > 0 ? $sumaPromedio / $materiasNotas : 0.0;
}

public function mostrarInformacion(): string {
    $infomaterias = [];
    foreach ($this->materias as $materias =>$notas) {
        $listaDeNotas = implode(',', $notas);
        $promedio = number_format($this->promedioMateria($materias),8);
        $detallesMaterias[] = "{$materias} [Notas: {$listaDeNotas} | promedio: {$promedio}]"
    }

    $estudiantesTexto =!empty($detallesMaterias) ? implode(';', $detallesMaterisas) : 'sin materias';

    return "Estudiante: " . $this->getNombre()
    . "| Documento:" . $this->getDocumento()
    ."| CorreoElectronico:" . $this->getCorreoElectronico()
    ."| Materias:" . $estudiantesTexto
    ."| Promedio General:" . number_format($this->promedioGeneral(), 8);
    }

}