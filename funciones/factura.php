<?php
const IVA=0.21;
$with_line=30;
$linea=str_repeat("=",$with_line);
$cliente = "Juan Pérez";
$fecha = date("d/m/Y");
$factura = 1;
$cantidad1 = rand(1,100);
$cantidad2 = rand(1,100);
$producto1 = "Cuadros";
$precio1 = rand(1, 100);
$producto2 = "Luminarias intensas";
$precio2 = rand(1, 100);
//valores subtotatles y total
$subtotal1 = $precio1 * $cantidad1;
$subtotal2 = $precio2 * $cantidad2;
$subtotal=$subtotal1 + $subtotal2;
$iva= IVA*$subtotal;
$total = $subtotal + $iva;


//$facturaContent=<<<FACTURA
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Document</title>
    
</head>
<body>
<pre >
====================================================================
        Factura numero : <?= $factura?>

====================================================================
Cliente: <?= $cliente?>

Fecha: <?= $fecha?>

Producto1: <?= $producto1?> - Precio 1: <?= number_format($precio1,2)?> Cantidad: <?= $cantidad1?>

Producto2: <?=$producto2 ?> - Precio 2: <?= number_format($precio2,2)?> Cantidad: <?= $cantidad2?>

====================================================================
FACTURA:
    subtotal 1: <?=$subtotal1?>

    subtotal 2: <?=$subtotal2?>

    iva: <?=$iva?>

    total: <?=$total?>
<table style="margin: 0px auto;">
<caption> FACTURA numero: $factura</caption>
<tr>
<td></td>
</tr>
</table>
</pre>
</body>
</html>


