<?php

?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tablas Ascii</title>
    <link rel="stylesheet" href="Styles/Style.css">
</head>
<body>
<table class="Tabla">
    <caption>
        Tabla Ascii
    </caption>
    <tr>

        <th>Codigo</th>
        <th>Caracter</th>

    </tr>

    <?php
    for ($i=0;$)

    for ($n = 33; $n < 128; $n++) {
        $letra = chr($n);

        echo " <tr>    
            <td>$n</td>
            <td>$letra</td>
 
                    </tr>";

    }
    ?>

</table>

</body>
</html>
