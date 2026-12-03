<?php
$hora=rand(0,23);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Saludo según la hora</title>
    <link rel="stylesheet" href="/servidor/css/Style.css">
</head>
<body>
<div class="container">
    <div class="box">
        <h2>Saludo según la hora del día</h2>
        <p>Hora generada: 09:00</p>
    </div>

    <div class="box">
        <h2>Resultado</h2>
        <hr>

        <?php if($hora>=6 AND  $hora<=11):?>
            <h2>☀️ ¡Buenos días!</h2>
        <h2>Son las <?=$hora?> de la mañana</h2>
        <p>Es hora de comenzar el día.</p>

        <?php elseif($hora>=12 && $hora<=19):?>
            <h2>☀️ ¡Buenos días!</h2>
            <h2>Son las <?=$hora?> de la tarde</h2>
            <p>Disfruta de la tarde</p>
        <?Php else:?>
            <h2>☀️Buenas noches</h2>
            <h2>Son las <?=$hora?> de la noche</h2>
            <p>Es hora de descansar</p>
        <?php endif;?>
    </div>
</div>
</body>
</html>
