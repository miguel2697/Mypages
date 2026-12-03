<?php
$day=rand(1,31);
$month=rand(1,12);
$year=rand(1970,2026);
$year2=$year%100;

$fechaCorta=sprintf("Fecha corta: %d-%d-%d", $day, $month, $year2);
//dos es la anchura, el 0 adelante significa que lo rellene con 0
$fechaLarga=sprintf("Fecha larga: %'#02d-%'#02d-%d", $day, $month, $year);


?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Document</title>
</head>
<body>
<?=$fechaLarga;
echo "<br />";
echo $fechaCorta;
?>
</body>
</html>
