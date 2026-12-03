<?php
$n = rand(32,125);
$letra=chr($n);
$nsj = printf("Valor de -%85d- en caracter es -%'#5s-'", $n,$letra);

?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Document</title>
</head>
<body>
    <?=
    $nsj
    ?>
</body>
</html>
