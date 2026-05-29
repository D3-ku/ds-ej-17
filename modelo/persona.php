<?php

class Persona{
    public $Nombre;
    public $Apellido;
    public $Documento;
    public $Direccion;

    public function MostrarInformacion(){
        echo 'Nombre '.$this->Nombre . '<br>';
        echo 'Apellido ' .$this->Apellido . '<br>';
        echo 'Documento ' .$this->Documento . '<br>';
        echo '-------------<br>';
        echo 'Direccion: <br>';
        echo 'Calle ' .$this->Direccion->Calle . '<br>';
        echo 'Numero ' .$this->Direccion->Numero . '<br>';
        echo 'Ciudad ' .$this->Direccion->Ciudad . '<br>';
    }
}