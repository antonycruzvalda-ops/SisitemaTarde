<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pedir 3 Notas </title>
</head>
<body>
    <h1>Pedir Notas</h1>
    <form method="POST" action=""> 
        <label for = "nombre" :>Nombre:</label> 
        <input type="text" id="nombre" name="nombre" required>
        <br><br>
       <label for = "numero1" :>Numero1</label> 
        <input type="number" id="numero1" name="numero1" required>
        <br><br>
        <label for="numero2">Numero 2:</label>
        <input type="number" id="numero2" name="numero2" required>
        <br><br>
        <label for="numero3">Numero 3:</label>
        <input type="number" id="numero3" name="numero3" required>
         <input type="submit" value="Calcular Nota Final">
        <input type="reset" value="Limpiar">
    </form> 
    <?php
      if ($_SERVER["REQUEST_METHOD"] == "POST") 
{
    $numero1 = $_POST['numero1'];
    $numero2 = $_POST['numero2'];
    $numero3 = $_POST['numero3'];
    if ($numero1 < 0 || $numero1 > 100 || $numero2 < 0 || $numero2 > 100 || $numero3 < 0 || $numero3 > 100)
    {
        echo "Por Favor, Ingrese Valores Numericos Validos. ";
        exit;
    }
    else{
        calcularNotaFinal ($numero1,$numero2,$numero3);
    }
} else {
    $numero1 = 0;
    $numero2 = 0;
    $numero3 = 0;

}
function calcularNotaFinal ($numero1, $numero2, $numero3){
    $resultado =($numero1 + $numero2+ $numero3)/3;
    echo"La Nota Final es : $resultado <br>";
    if ($resultado >= 61) {
        echo "¡Felicidades! Has Aprobado el Curso.";
    }
    else{
        echo "Lo Siento , No has Aprobado el Curso. ";
    }

    }

    /*if (is_numeric($numero1) && is_numeric($numero2) && is_numeric($numero3))
    {
        $Resultado=($numero1+$numero2+$numero3)/3;
        echo "<h2>Resultados:</h2>";
        echo "El Promedio es: " . $Resultado . "<br>";
    }
    */
    ?>  
</body>
</html>     
   