<?php



$op1=rand(0,50);
$op2=rand(0,50);
$suma=$op1+$op2;
$rest=$op1-$op2;
$multiplicar=$op2*$op1;
$division=$op1/$op2;
$modulo=$op2%$op1;
$potencia=$op1**$op2;


?>


<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio PHP</title>
    <link rel="stylesheet" href="/expresiones/Mystyle/Style.css">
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
            <thead>
            <tr>
                <th>Operación</th>
                <th>Operador</th>
                <th>$a</th>
                <th>$b</th>
                <th>Expresión PHP</th>
                <th>Evaluación</th>
                <th>Resultado</th>
                <th>Tipo</th>
            </tr>
            </thead>
            <tbody>

            </tbody>
        </table>
    </section>

</div>

</body>
</html>