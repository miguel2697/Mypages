<?php
/*
 Crea un programa PHP que controle el acceso a una atracción de
 un parque de diversiones según la edad y la altura de una persona.

Genera una edad aleatoria entre 8 y 25 años utilizando rand().
Genera una altura aleatoria entre 100 y 200 cm.
Muestra la edad y la altura generadas en negrita.
Comprueba las condiciones en este orden:
Si la edad es inferior a 12 años, deniega el acceso por edad insuficiente.
Si tiene al menos 12 años, pero mide menos de 140 cm, deniega el acceso por altura insuficiente.
En cualquier otro caso, permite el acceso a la atracción.
Muestra el mensaje en rojo si el acceso está denegado y en verde si está permitido.
 */

$edad= rand(8,25);

$altura= rand(100,200);
$color="";
$mgs="";


if ($edad<12){
    $mgs="Acceso denegado: edad insuficiente.";
    $color="red";
}else if ($altura<140){
    $mgs="Acceso denegado: altura insuficiente.";
    $color="red";
}else {
    $mgs="¡Acceso permitido! Disfruta de la atracción.";
    $color="green";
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
        <p> Crea un programa PHP que controle el acceso a una atracción de un parque de diversiones según la edad y la altura de una persona.

            Genera una edad aleatoria entre 8 y 25 años utilizando rand().
            Genera una altura aleatoria entre 100 y 200 cm.
            Muestra la edad y la altura generadas en negrita.
            Comprueba las condiciones en este orden:
            Si la edad es inferior a 12 años, deniega el acceso por edad insuficiente.
            Si tiene al menos 12 años, pero mide menos de 140 cm, deniega el acceso por altura insuficiente.
            En cualquier otro caso, permite el acceso a la atracción.
            Muestra el mensaje en rojo si el acceso está denegado y en verde si está permitido.</p>
    </section>

    <section class="box">
        <h2>Resultado</h2>

        <p>Aquí el resultado</p>
        <?="<Strong> La edad es: $edad</Strong>"; ?>
        <br>
        <?="<Strong> La altura es: $altura</Strong>"?>
        <br>
        <?="<span style='color: $color'><strong>$mgs</strong></span>"?>
    </section>

</div>

</body>
</html>