<?php
/**
 * CONTROLADOR
 *
 * Aquí escribimos la lógica del ejercicio.
 * Calculamos los resultados y preparamos
 * las variables que utilizará la vista.
 */

$numero = rand(1, 100);
$intentos = 0;
$contador = 0;
$lowerLimit = 1;
$upperLimit = 100;
$mgs = "";
$vidas=7;

$mgs = $mgs . "<p> El numero secreto es: $numero </p>";
while ($intentos != $numero && $contador<$vidas) {
    if ($intentos > $numero) {
        $contador++;
        $mgs .= $intentos . " es demasiado grande, " ."intentos: ".$contador. "</br>";
        $upperLimit = $intentos;
        $intentos = rand(1 + $lowerLimit, $upperLimit - 1);


    } elseif ($intentos < $numero) {
        $contador++;
        $mgs .= $intentos . " es demasiado pequeño, "."intentos: ".$contador . "</br>";
        $lowerLimit = $intentos;
        $intentos = rand(1 + $lowerLimit, $upperLimit - 1);


    }

}
$mgs = $mgs . "</br>";

if ($contador >= $vidas) {
    $mgs= $mgs . "Has perdido". "</br>";
}else{
    $mgs= $mgs . "has ganado". "</br>";
}
$mgs = $mgs . "intentos " . $intentos . " igual a " . $numero . " Felicidades " . "</br>";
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
        <?php
        echo "<h1> $mgs</h1>";
        ?>

    </section>

</div>

</body>
</html>
