<?php
$factor= rand(0,10);
$resultado=$factor;
$mgs="";


switch(true){
    case $factor>1:
        for($i=1;$i<$factor;$i++){
            $resultado *= $i;
            $mgs.="$factor por $i es igual a ".$resultado."</br>";

        }
        break;
    case $factor===0:
        $mgs.= "EL factorial de $factor es igual a 0</br>";
         break;
    case $factor<0:
        for($i=1;$i>$factor;$i--){
            $resultado *= $i;
            $mgs.="$factor por $i es igual a ".$resultado."</br>";

        }
        break;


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
        <?php
            echo "<h1>$mgs</h1>"
        ?>
    </section>

</div>

</body>
</html>