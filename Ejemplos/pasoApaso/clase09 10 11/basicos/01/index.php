<?php

class Alumno {
    public function saludar(){
       return "Hola"; 
        
    }
 

//creo miembros
 
    public string $nombre = "";
   
    public int $edad = 0;

    public string $email = "";

    public function __construct() {
        $this->nombre = "";
        $this->edad = 0;
        $this->email = "";
    }

}

$alumno1 = new Alumno();

$alumno1->nombre = " Juan ";
$alumno1->edad = 25;
$alumno1->email = "juan@ejemplo.com";


echo $alumno1->saludar () . "\n"; 
echo $alumno1->nombre . "\n";







?>
