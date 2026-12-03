<?php

$passwd=null;
$caracteres=0;




while (preg_match('/[a-zA-Z]/', $passwd)!=true
        and preg_match('/\d/', $passwd)!=true AND
        preg_match('/[^\p{L}\p{N}\s]/u',$passwd)!=true)
{
    for ($i=0;$i<8;$i++){
        $interval=rand(0,3);
        $passwd=match ($interval){
            0 => $passwd=$passwd.chr(rand(48,57)),
            1 => $passwd=$passwd.chr(rand(65,90)),
            2 => $passwd=$passwd.chr(rand(97,122)),
            3 => $passwd=$passwd.chr(rand(33,126)),
        };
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
        echo "<h1>$passwd </h1>";
        ?>
    <!--
        Aquí el resultado o parte de la vista
        Será html y php a veces solo visualizar variables

    -->
    </section>

</div>

</body>
</html>