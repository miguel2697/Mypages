<?php
/**
 * CONTROLADOR
 *
 * Aquí escribimos la lógica del ejercicio.
 * Calculamos los resultados y preparamos
 * las variables que utilizará la vista.
 */

$numero=rand(1,10);
$mensaje="";
$mensaje2="";
/*
for ($i=1; $i <= 10 ; $i++) {
     $mensaje=$mensaje.$numero." por ".$i." Es igual a ".$numero*$i."<br>";
}
*/
for ($i=1; $i <= 10 ; $i++) {
    $valor= $numero * $i;
    $mensaje=$mensaje."<tr>
                           <td> $numero</td>
                           <td>Por $i es igual</td> 
                           <td>$valor</tr>
                            ";
}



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
    <!--
        Aquí el resultado o parte de la vista
        Será html y php a veces solo visualizar variables

    -->
        <table>
            <?=$mensaje?>

        </table>

    </section>


</div>

</body>
</html>
