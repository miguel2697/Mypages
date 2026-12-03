<?php

$randSize = rand(1, 6);
$red = rand(0, 255);
$green = rand(0, 255);
$blue = rand(0, 255);
$color = sprintf("#%02x%02x%02x", $red, $green, $blue);

$password="12345";

$length = strlen($password);

/**
 * CONTROLADOR
 *
 * Aquí escribimos la lógica del ejercicio.
 * Calculamos los resultados y preparamos
 * las variables que utilizará la vista.
 */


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
        echo "<h$randSize style='color: $color'> 
        Tittulo en 
        tamaño $randSize y color rojo: $red, azul: $blue y verde: $green Color: $color
        
        </h$randSize >";

        echo "<h1>$password Tine $length caracteres </h1>"

        ?>
        <!--
            Aquí el resultado o parte de la vista
            Será html y php a veces solo visualizar variables

        -->
    </section>

</div>

</body>
</html>