<?php
$edad=rand(16,80);
$compra=rand(10,200);


?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Descuento en una tienda</title>
    <link rel="stylesheet" href="/servidor/css/Style.css">
</head>
<body>
<div class="container">
    <div class="box">
        <h2>Ejercicio: Descuento en una tienda</h2>
        <p>
            Comprueba si un cliente tiene derecho
            a un descuento especial del 10 %.
        </p>
        <ul>
            <li>Genera una edad entre 16 y 80 años.</li>
            <li>Genera una compra entre 10 y 200 €.</li>
            <li>Determina aleatoriamente si es socio.</li>
            <li>El cliente debe tener al menos 65 años
                <strong>o</strong> ser socio.</li>
            <li>Además, la compra debe ser de
                <strong>50 € o más</strong>.</li>
            <li>Utiliza los operadores
                <code>||</code> y <code>&amp;&amp;</code>.</li>
            <li>Calcula el descuento y el precio final.</li>
        </ul>
    </div>

    <!-- Sección para el resultado de PHP -->
    <div class="box">
        <h2>Resultado</h2>
        <hr>

        <p>
            Edad: <strong>43 años</strong>
        </p>

        <p>
            Es socio:
            <strong>Sí</strong>
        </p>

        <p>
            Importe de la compra:
            <strong>142 €</strong>
        </p>

        <h2 style="color: green">
            ¡Tienes un 10 % de descuento!    </h2>

        <p>
            Descuento:
            <strong>14.20 €</strong>
        </p>

        <p>
            Total a pagar:
            <strong>127.80 €</strong>
        </p>
    </div>
</div>
</body>
</html>
