<?php 

namespace controller;

use model\Persona;
use model\Docente;
use model\Estudiante;
use model\estudiantes;
use model\PersonalAdministrativo;

class PlataformaEduController {
    private Vistaplata $vista;
    public function __construct(Vistaplata $vista) {
        $this->vista = $vista;
    }

public function ejecutar(): void{
$cantidadEstudiante = 8;
$cantidadDocentes = 2;
$cantidadPersonalAdministrativo = 4;

$datosEstudiante = [
    ['nombre'=> 'Camilo Andres Lopez', 'documento'=>'1095833333', 'correo'=> 'camilolo@gmail.edu.co'],
    ['nombre'=>'Camila Cadenas', 'documento'=>'1095845345','correo'=>'ccadenas@gmail.edu.co'],
    ['nombre'=> 'Silvia Castro', 'documento'=>'1095755762','correo'=>'silviacas@gmail.edu.co'],
    ['nombre'=> 'Carlos Mendez', 'documento'=>'109586672543','correo'=>'carlosm@gmail.ed.co'],
    ['nombre'=> 'Valentina Rojas', 'documento'=>'1095833254','correo'=>'valerojas@gmail.edu.co'],
    ['nombre'=> 'Sebastian Rizo', 'documento'=>'1095764411','correo'=>'rizoseabs@gmail.edo.co'],
    ['nombre'=>'Daniela Rincon', 'documento'=>'1018698163','correo'=>'Danielar@gmail.edo.co'],
    ['nombre'=>'Julian Cala', 'documento'=>'1098742111','correo'=>'julic@gmail.edi.co'],
];
$datosDocente = [
    ['nombre'=>'Diana Castro', 'documento'=>'52987654','correo'=>'Dcastro@gmail.edu.co','curso'=>'Programacion PHP'],
    ['nombre'=>'Paola Navarro', 'documento'=>'10976551', 'correo'=>'PaoNava@gmail.edu.co','curso'=>'Base de Datos']
];
$datosPersonalAdministrativo = [
    ['nombre'=>'Andres Palomino', 'documento'=>'80432879','correo'=>'andrespalo@gmail.edu.co','cargo'=>'limpieza','dependencia'=>'aseo'],
    ['nombre'=>'Adriana Restrepo','documento'=>'80956172','correo'=>'adrires@gmail.edu.co','cargo'=>'registro academico','dependecia'=>'administrativo'],
    ['nombre'=>'Pedro Rojas','documento'=>'70988549','correo'=>'pedroR@gmail.edu.co','cargo'=>'administrador', 'dependencia'=>'administrativo'],
    ['nombre'=>'Maria Velazquez','documento'=>'10954421','correo'=>'mariavela@gmail.edu.co','cargo'=>'secretaria','dependencia'=>'coordinacion academia'],
];
$estudiante =[];
for ($i =0; $i < $cantidadEstudiante; $i++)
    $d =$datosEstudiante[$i];
$estudiante[] = new estudiantes ($d['nombre'], $d['documento'], $d['correo']);
}
$docente =[];
for ($i = 0;$i < $cantidadDocentes; $i++){
    $d = $datosDocentes[$i];
    $profesor = new profesores($d['nombre'], $d['documento'],$d['correo']);
    $profesor->asignarMaterias($d['materias']);
    $docentes[] = $docente;
}
$PersonalAdministrativo =[];
for ($i =0; $i < $cantidadPersonalAdministrativo; $i++) {
    $d = $datosPersonalAdministrativo[$i];
    $admin = new PersonalAdministrativo($d['nombre'], $d['documento'], $d['correo'], $d['cargo'], $d['dependencia']);
    $personaAdministrativo[] = $admin;
}

$estudiante[0]->asignarMsterias('base de datos');
$docente[0]->asignarMaterias($estudiante[0],);

totalPersonas = Persona::get
}