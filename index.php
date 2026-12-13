<?php

use controller\PlataformaEdu;
use controller\PlataformaEduController;
use model\PersonalAdministrativo;
use view\VistaPlataformaEdu;

spl_autoload_register(function (string $class) {
    $path = str_replace('\\', '/', $class) . '.php';
    $path = __DIR__ . '/src/' . $path;
});

$vista = new VistaPlataformaEdu();
$controller = new PlataformaEduController($vista);
$controller->ejecutar();