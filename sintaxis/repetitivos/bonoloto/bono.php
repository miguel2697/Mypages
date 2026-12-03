
<?php
/**
 * CONTROLADOR
 *
 * Aquí escribimos la lógica del ejercicio.
 * Calculamos los resultados y preparamos
 * las variables que utilizará la vista.
 */
$n1=rand(1,49);
do{
    $n2=rand(1,49);
}while($n1==$n2);

do {
    $n3=rand(1,49);
}while($n1==$n3 or $n2==$n3);

do{
    $n4=rand(1,49);
}
while($n1==$n4 or $n2==$n4 or $n3==$n4);

do{
    $n5=rand(1,49);
}
while($n1==$n5 or $n2==$n5 or $n3==$n5 or $n4==$n5);

/*
$mensaje="";
for ($i=0; $i<=5; $i++){
    $mensaje = $mensaje."<span class='bonoloto'> '$n+{$i} </span>";
}
*/


?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio PHP</title>
    <link rel="stylesheet" href="/servidor/css/Style.css">
    <link rel="stylesheet" href="css/bonoStyle.css">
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
        <?php
        echo "<span class='bonoloto'> $n1 </span>";
        echo "<span class='bonoloto'> $n2 </span>";
        echo "<span class='bonoloto'> $n3 </span>";
        echo "<span class='bonoloto'> $n4 </span>";
        echo "<span class='bonoloto'> $n5 </span>"
        ?>

    </section>

</div>

</body>
</html>
