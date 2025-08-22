<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>OPERACIONES</h1>
    <form method="POST" action="">
        <label for ="numero1":>Numero1</label>
        <input type="number" id="numero1" name="numero1" required>
        <br><br>
        <label for="numero2">Numero 2:</label>
        <input type="number" id="numero2" name="numero2" required>
        <br><br>
        <input type="submit" value="Calcular">
</form>
<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") 
{
    //Verifica si se han enviado los datos del formulario
    //Captura los datos del formulario y los almacena en variable
    $numero1 = $_POST['numero1'];
    $numero2 = $_POST['numero2'];

    //Realiza Las Operaciones
    if (is_numeric($numero1) && is_numeric($numero2))
    {
        $suma=$numero1+$numero2;
        $resta=$numero1-$numero2;
        $multiplicacion=$numero1*$numero2;
        if ($numero2!= 0){
            $division=$numero1/$numero2;
        }
        else {
            $division = "Error: Division por Cero";
        }
        echo "<h2>Resultados:</h2>";
        echo "Suma: " . $suma . "<br>";
        echo "Resta". $resta ."<br>";
        echo "Multiplicion :". $multiplicacion ."<br>";
        echo "Division". $division ."<br>";
    }
    else {
        echo "Por Favor, Ingrese numeros validos.";
    }

   /*  $suma=$numero1+$numero2;
    $resta=$numero1-$numero2;   
    $multiplicacion=$numero1*$numero2;
    $modulo=$numero1%$numero2;
    $potencia=pow($numero1,$numero2);
    $raiz=sqrt($numero1);
   
      //Mostrar resultado
    echo "<h2>Resultados</h2>";
    echo "<ul>";
    echo "<li><strong>Suma:</strong> $suma;</li>";
   echo  "<li><strong>Resta:</strong> $resta; </li>";
   echo " <li><strong>Multiplicacion:</strong>< $multiplicacion>;</li>";
   echo  "<li><strong>Modulo:</strong><  $modulo;> </li>";
   echo " <li><strong>Potencia:</strong><  $potencia;> </li>";
   echo  "<li><strong>Raiz cuadrada de :</strong><  $raiz;> </li>";
    echo "</ul>"; */
}
    ?>
</body>
</html>