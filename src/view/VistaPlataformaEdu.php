<?php

namespace view;



class VistaPlataformaEdu
{
    public function mostrarPlataforma(array $estudiantes, array $docentes, array $administrativos, int $totalPersonas): void {
        echo "Centro de Formacion - Plataforma Academica <br> <br>";

        echo "Estudiantes(" . count($estudiantes) ."): <br>";
        foreach ($estudiantes as $estudiante) {
            echo $estudiante->mostrarInformacion(). "<br>";
        }

        echo "<br> Docentes (" . count($docentes) . "):<br>";
        foreach($docentes as $docente) {
            echo $docente->mostrarPlataforma() . "<br>";
        }

        echo "<br> Personal Administrativo (" . count($administrativos) ."): <br>";
        foreach($administrativos as $administrativo) {
            echo $administrativo->mostrarPlataforma() . "<br>";
        }
        echo "<br> Total de Personas:" . $totalPersonas;
    }
}