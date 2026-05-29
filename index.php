<?php

require_once 'modelo/persona.php';
require_once 'modelo/direccion.php';

$d=new Direccion();
$d->Calle = 'Magdalenea';
$d->Numero = '2005';
$d->Ciudad = 'Rosario';

$p=new Persona();
$p->Documento = '465465465';
$p->Nombre = 'Ulises';
$p->Apellido = 'acosta';
$p->Direccion = $d;

$p->MostrarInformacion();
