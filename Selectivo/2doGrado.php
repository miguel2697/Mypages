<?php
//Identificar las variables
//coeficientes de la ecuacion
$val_a = rand(0, 100);
$val_b = rand(0, 100);
$val_c = rand(0, 100);
$discriminante = $val_b * $val_b - 4 * $val_a * $val_c;
//Para mostrar resultados
$resultado1 = null;
$resultado2 = null;
$mensaje = "";

//para la vista
$tipo_ecuacion = "";
$ecuacion = "{$val_a}x<sup>2</sup> + {$val_b}x +$val_c =0";
echo $ecuacion;

if ($val_a == 0 and $val_b != 0) {
    $tipo_ecuacion = "Ecuacion de primer grado";
    $resultado1 = -$val_b / $val_c;
    $resultado2 = +$val_b / $val_c;
    $mensaje = $tipo_ecuacion . " El resultado uno es: " . $resultado1 . ", El resultado dos es: " . $resultado2;
} else {
    if ($discriminante >= 0) {
        $tipo_ecuacion = "Ecuacion de segundo grado";
        $resultado1 = sprintf("%.2f",-$val_b - (sqrt($discriminante) / (2 * $val_a)));
        $resultado2 = sprintf("%.2f",-$val_b + (sqrt($discriminante) / (2 * $val_a)));

        $mensaje = $tipo_ecuacion . " El resultado uno es: " . $resultado1 . ", El resultado dos es: " . $resultado2;
    } else {
         $tipo_ecuacion = "Ecuacion de segundo grado con numeros complejos";
         $parte_real=-$val_b/2*$val_a;
         $parte_imaginaria=sqrt(-$discriminante)/2*$val_a;
         $resultado1=sprintf("%.2f",-$parte_real-$parte_imaginaria);
         $resultado2=sprintf("%.2f",-$parte_real+$parte_imaginaria);
         $mensaje= $tipo_ecuacion . " El primer resultado es: " . $resultado1 . ", El resultado dos es: " . $resultado2; ;
    }
}


if ($val_c == 0) {
    $mensaje = "No hay solucion";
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

        <h3>Valores a: <?= $val_a ?> b:<?= $val_b ?> c:<?= $val_c ?> </h3>
        <p>Aquí el resultado</p>
        <h3> <?= $mensaje ?> </h3>

        <!--
            Aquí el resultado o parte de la vista
            Será html y php a veces solo visualizar variables

        -->
    </section>

</div>

</body>
</html>
