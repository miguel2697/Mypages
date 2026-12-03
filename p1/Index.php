<?php

//Genero un valor aleatorio entre 33 y 127
//Muestro una tabla html con los valores decimal (d),
// octal (%o), binario(%b), HExadecimal %x y caracter (%c)

$n = rand(33,127);




?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Ejercisio</title>
</head>
<body>
<h1>


</h1>
<table border="1px solid green">
    <tr>
        <th>Decimal</th>
        <th>Octal</th>
        <th>Binaria</th>
        <th>Hexadecimal</th>
        <th>Carcter</th>
    </tr>
    <tr>
        <td><?php

            printf("%d-", $n);
            ?></td>
        <td>
            <?php
            printf("%o-", $n);
            ?>


        </td>
        <td><?php
            printf("%b-", $n);
            ?></td>
        <td>

            <?php
                printf("%x-", $n);
            ?>
        </td>
        <td>
            <?php
            printf("%c-", $n);
            ?>

        </td>
    </tr>
</table>

</body>
</html>

