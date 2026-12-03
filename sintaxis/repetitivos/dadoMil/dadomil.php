<?php
/**
 * CONTROLADOR
 *
 * Aquí escribimos la lógica del ejercicio.
 * Calculamos los resultados y preparamos
 * las variables que utilizará la vista.
 */

$cara1=0;
$cara2=0;
$cara3=0;
$cara4=0;
$cara5=0;
$cara6=0;
$dado=0;
$msg="";


for ($i=0; $i < 1_000_000 ; $i++) {
    $dado=rand(1,6);
    match ($dado) {
      1 => $cara1++,
      2 => $cara2++,
      3 => $cara3++,
      4 => $cara4++,
      5 => $cara5++,
        6 => $cara6++,
    };
}
$porcentage1=(($cara1/1_100_100)*100)."%";
$porcentage2=(($cara2/1_100_100)*100)."%";
$porcentage3=(($cara3/1_100_100)*100)."%";
$porcentage4=(($cara4/1_100_100)*100)."%";
$porcentage5=(($cara5/1_100_100)*100)."%";
$porcentage6=(($cara6/1_100_100)*100)."%";

$msg="
        <table>
        <tr>
        <td>
        El numero 1  ha salido $cara1 veces $porcentage1
        </td>
        <td>
        El numero 2  ha salido $cara2 veces $porcentage2
        </td>
        <td>
        El numero 3  ha salido $cara3 veces $porcentage3
        </td>
        <td>
        El numero 4  ha salido $cara4 veces $porcentage4
        </td>
        <td>
        El numero 5  ha salido $cara5 veces $porcentage5
        </td>
        <td>
        El numero 6  ha salido $cara6 veces $porcentage6
        </td>
        </tr>
        </table>
        "
        ;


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
        <?=$msg?>
    </section>

</div>

</body>
</html>