<?php

class Empresa
{
    public $Nombre;
    public $Direccion;
    public $Empleado;

    public function MostrarEmpresa()
    {
        echo 'Datos de la empresa: <br>';
        echo 'Nombre: ' . $this->Nombre . '<br><br>';
        

        echo 'Datos de la dirección: <br>';
        echo 'Calle: ' . $this->Direccion->Calle . '<br>';
        echo 'Ciudad: ' . $this->Direccion->Ciudad . '<br><br>';
       

        echo 'Datos del empleado: <br>';
        echo 'Nombre: ' . $this->Empleado->Nombre . '<br>';
        echo 'Puesto: ' . $this->Empleado->Puesto . '<br>';
    }
}