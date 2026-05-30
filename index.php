<?php

require_once 'modelo/direccion.php';
require_once 'modelo/empleado.php';
require_once 'modelo/empresa.php';


$d = new Direccion();
$d->Calle = 'San Martin';
$d->Ciudad = 'Rosario';


$e = new Empleado();
$e->Nombre = 'Juan Perez';
$e->Puesto = 'Programador';


$emp = new Empresa();
$emp->Nombre = 'Mi Empresa';
$emp->Direccion = $d;
$emp->Empleado = $e;

$emp->MostrarEmpresa();