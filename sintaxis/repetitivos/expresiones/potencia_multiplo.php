<?php
//Guardar los resultados en una variable
$potencias="";
$varibles=2;
$contador=0;
$multiplos="";
for ($i=0; $i < 20; $i++) {
    $potencias .="$varibles <sup>$i</sup> " . $varibles**$i."</br>";
}

$multiplos .= "Los mutiplos de 5 son: ";
for ($i=0; $i <= 100; $i++) {
    if ($i%5===0) {
        $multiplos .= " $i ";
    }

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
    <?php
    echo "<p> $potencias  </p>";
    echo "<p> $multiplos </p>"

    ?>

    </section>

</div>

</body>
</html>