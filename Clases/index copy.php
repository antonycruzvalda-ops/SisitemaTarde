<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Título de la Página</title>
    <link rel="styleSheet" href="estilo.css">
</head>
<body>

    <h1>Formulario Persona</h1>
    <form action="" method="POST">
        <label for ="nombre">Nombre</label>
        <input type ="text" name="nombre" required>
        
        <label for ="telefono">Telefono</label>
        <input type ="text" name="telefono" required>
        <label for ="edad">Edad</label>
        <input type ="number" name="edad" required>
        <input type="submit" value ="Enviar Datos" >
    </form>
<?php
include 'persona.php';

if  ($_SERVER["REQUEST_METHOD"]=="POST"){
    $nombre= ($_POST["nombre"]);
    $telefono= ($_POST["telefono"]);
    $edad= ($_POST["edad"]);
    try{
    $persona1 = new persona($nombre,$telefono,$edad);
    echo"<br>";
    echo "<div class='resultado'>";
    $persona1-> mostrarPersona();
    echo "</div>";
    }
    catch (Exception $error){
        echo $error->getMessage();
    }
   
}
?>
