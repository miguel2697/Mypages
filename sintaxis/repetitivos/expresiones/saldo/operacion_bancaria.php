<?php
//Variables a utilizar
$cuenta_corriente=1000;
$cuanta_ahorro=2000;
$tipo_cuenta="ahorro";
$mgs="";
$mgs2="";

switch ($tipo_cuenta){
    case "ahorro":
        $saldo=&$cuanta_ahorro;
    case "corriente":
        $saldo=&$cuenta_corriente;
}

$saldo+=200;
$mgs="La cuenta es $tipo_cuenta y el saldo es $saldo";

$tipo_cuenta="corriente";
$saldo-=100;
switch ($tipo_cuenta){
    case "ahorro":
        $saldo=&$cuanta_ahorro;
    case "corriente":
        $saldo=&$cuenta_corriente;
}
$mgs2="La cuenta es $tipo_cuenta y el saldo es $saldo";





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
        <?="<p>$mgs</p> </br>
            <p>$mgs2</p> </br>"?>
    </section>

</div>

</body>
</html>