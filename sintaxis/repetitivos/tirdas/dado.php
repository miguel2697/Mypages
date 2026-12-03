<?php
/**
 * CONTROLADOR
 *
 * Aquí escribimos la lógica del ejercicio.
 * Calculamos los resultados y preparamos
 * las variables que utilizará la vista.
 */

$contador = 0;
$mgs="";
$tiradas=0;

do{
    $contador= rand(1,6);
    $mgs=$mgs." El valor es: ".$contador."</br>"."<img s rc='images/dado_$contador.png'>"."</br>";
    $tiradas++;


}while($contador != 6);
$mgs=$mgs."Numero de tiradas es: ".$tiradas."</br>";
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio PHP</title>
    <link rel="stylesheet" href="/servidor/css/Style.css">
</head>
<body>

<div class="container">

    <section class="box">
        <h2>Enunciado</h2>
        <p> El enunciado.</p>
    </section>

    <section class="box">
        <h2>Resultado</h2>

        <p>Aquí el resultado</p>

        <?=$mgs?>

    <!--
        Aquí el resultado o parte de la vista
        Será html y php a veces solo visualizar variables

    -->
    </section>

</div>

</body>
</html>
