<?php 

namespace controller;

use model\Persona;
use model\Docente;
use model\Estudiante;
use view\VistaPlataformaEdu;
use model\PersonalAdministrativo;

class PlataformaEduController {
    private VistaPlataformaEdu $vista;
    public function __construct(VistaPlataformaEdu $vista) {
        $this->vista = $vista;
    }

public function ejecutar(): void{
$cantidadEstudiante = 8;
$cantidadDocentes = 2;
$cantidadPersonalAdministrativo = 4;

$datosEstudiantes = [
    ['nombre'=> 'Camilo Andres Lopez', 'documento'=>'1095833333', 'correo'=> 'camilolo@gmail.edu.co'],
    ['nombre'=>'Camila Cadenas', 'documento'=>'1095845345','correo'=>'ccadenas@gmail.edu.co'],
    ['nombre'=> 'Silvia Castro', 'documento'=>'1095755762','correo'=>'silviacas@gmail.edu.co'],
    ['nombre'=> 'Carlos Mendez', 'documento'=>'109586672543','correo'=>'carlosm@gmail.ed.co'],
    ['nombre'=> 'Valentina Rojas', 'documento'=>'1095833254','correo'=>'valerojas@gmail.edu.co'],
    ['nombre'=> 'Sebastian Rizo', 'documento'=>'1095764411','correo'=>'rizoseabs@gmail.edo.co'],
    ['nombre'=>'Daniela Rincon', 'documento'=>'1018698163','correo'=>'Danielar@gmail.edo.co'],
    ['nombre'=>'Julian Cala', 'documento'=>'1098742111','correo'=>'julic@gmail.edi.co'],
];
$datosDocentes = [
    ['nombre'=>'Diana Castro', 'documento'=>'52987654','correo'=>'Dcastro@gmail.edu.co','curso'=>'Programacion PHP'],
    ['nombre'=>'Paola Navarro', 'documento'=>'10976551', 'correo'=>'PaoNava@gmail.edu.co','curso'=>'Base de Datos']
];
$datosPersonalAdministrativo = [
    ['nombre'=>'Andres Palomino', 'documento'=>'80432879','correo'=>'andrespalo@gmail.edu.co','cargo'=>'limpieza','dependencia'=>'aseo'],
    ['nombre'=>'Adriana Restrepo','documento'=>'80956172','correo'=>'adrires@gmail.edu.co','cargo'=>'registro academico','dependecia'=>'administrativo'],
    ['nombre'=>'Pedro Rojas','documento'=>'70988549','correo'=>'pedroR@gmail.edu.co','cargo'=>'administrador', 'dependencia'=>'administrativo'],
    ['nombre'=>'Maria Velazquez','documento'=>'10954421','correo'=>'mariavela@gmail.edu.co','cargo'=>'secretaria','dependencia'=>'coordinacion academia'],
];
$estudiantes =[];
foreach ($datosEstudiantes as $d) {
    $estudiantes[] = new Estudiante($d['nombre'], $d['documento'], $d['correo']);
}

$docentes = [];
foreach($datosDocentes as $d) {
    $docente= new Docente($d['nombre'], $d['documento'], $d['correo']);
}

$personaAdministrativo = [];
foreach ($datosPersonalAdministrativo as $d) {
    $personaAdministrativo[] = new PersonalAdministrativo($d['nombre'], $d['documento'], $d['correo']);
}

$estudiantes[0]->inscripcionesMateria('Programacion PHP');
$estudiantes[0]->inscripcionesMateria('Base de Datos');

$docentes[0]->agregarCalificaciones($estudiantes[0], 'Programacion PHP', [4.5, 3.5, 4.2]);
$docentes[1]->agregarCalificaciones($estudiantes[0], 'Base de Datos', [4.0, 3.5, 4.5]);

$this->vista->mostrarPlataforma(
    $estudiantes,
    $docentes,
    $personaAdministrativo,
persona:: getTotalPersonas()
);
}
}
