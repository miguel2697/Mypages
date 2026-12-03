<?php
?>
<?php
/**
 * CONTROLADOR
 *
 * Aquí escribimos la lógica del ejercicio.
 * Calculamos los resultados y preparamos
 * las variables que utilizará la vista.
 */
$contador = 0;
$suma = 0;
$mgs="";
$color="";
$tiempo=0;



$contador=20;
while($contador >= 0){

    if ($contador % 2 == 0){
        $color="blue";
    }else{
        $color="red";
    }
    $tiempo=$tiempo+0.1;
    $mgs= $mgs."<p class='numero' style='color: $color; animation-delay: {$tiempo}s'>Despegue en $contador</p>";
         $mgs;

    $contador--;
}
 $mgs=$mgs."<p>Despegue!!</p>";

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio PHP</title>
    <link rel="stylesheet" href="/servidor/css/Style.css">
    <style>
        .numero {
            opacity: 0;
            animation: aparecer 0.3 forwards;

        }

        @keyframes aparecer {
            to { opacity: 1; }
        }
    </style>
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
            echo $mgs;

        ?>
    <!--
        Aquí el resultado o parte de la vista
        Será html y php a veces solo visualizar variables

    -->
    </section>

</div>

</body>
</html>
