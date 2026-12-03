<?php
$nombre = $_POST['nombre'];
$edad = $_POST['edad'];
$mensaje = "";

switch (true) {
    case $edad < 3:
        $mensaje = "Bebé";
        break;
    case $edad < 11:
        $mensaje = "Niñez";
        break;
    case $edad < 18:
        $mensaje = "Adolecencia";
        break;
    case $edad < 27:
        $mensaje = "juventud";
        break;
    case $edad < 60:
        $mensaje = "Adultez";
        break;
    case $edad <= 80:
        $mensaje = "Experimentado";
        break;
    default:
        if ($edad > 80) {
            $mensaje = "Disfrutando de la vida";
        }

}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Document</title>
</head>
<body>
<h1>Hola <?= $nombre ?> Tienes <?= $edad ?> de edad</h1>
<h2> Tu estas <?= $mensaje ?></h2>
<a href="index.html">Volver al index</a>

</body>
</html>