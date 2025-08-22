<?php
class persona {
    //Atributos
private $nombre;
private $telefono;   
private $edad;
// Metodo construtor
public function __construct($nombre=null,$telefono=null,$edad=null){
        $this -> setNombre($nombre);
        $this -> setTelefono($telefono);    
        $this -> setEdad(  $edad);
        
    }
//Metodos set y get
public function setNombre($nombre){
        if  (is_string($nombre) && !empty(trim($nombre)) && !ctype_digit($nombre)){
            $this ->nombre=$nombre;
        }else{
            throw new Exception("El Nombre no debe estar con solo numeros.");
        }
    }
public function getNombre(){
return $this->nombre;
}

public function setTelefono($telefono){
        if  (!empty(trim($telefono)) && ctype_digit($telefono)){
            $this -> telefono = $telefono;
        }else{
            throw new Exception("El Telefono no debe contener solo numeros y no debe estar vacio.");
        }
    }
public function getTelefono(){

return $this->telefono;
}
public function setEdad($edad){
        if  (is_numeric($edad) && ($edad>0)){
            $this -> edad = $edad;
        }else{
            throw new Exception("La Edad no puede ser numero negativo");
        }
    }
public function getEdad(){

return $this->edad;
}

public function mostrarPersona(){
echo "Nombre:". $this->nombre."<br>";
echo"Telefono:". $this->telefono."<br>";
echo"Edad:". $this->edad."<br>";
}
public function esMayorEdad(){
    if  ($this->edad>18){
        echo "$this->nombre es Mayor de Edad";
    }
    else {
        echo "$this->nombre es Menor de Edad";
    }
}
}

?>
