<?php

use controller\PlataformaEdu;
use view\VistaPlataforma;

spl_autoload_register(function (string $class) {
    $path = str_replace('\\', '/', $class) . '.php';
    $path = __DIR__ . '/src/' . $path;
});

$vista = new Vistaplataforma($vista);
$controller = new PlataformaEdu($vista);
$controller->ejecutar();