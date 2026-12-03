<?php
$mes=rand(0,15);
$nombre="";
$dias="";

/*
switch ($mes) {
    case 1:
        $nombre="Enero";
        break;
    case 2:
        $nombre="Febrero";
        break;
    case 3:
        $nombre="Marzo";
        break;
    case 4:
        $nombre="Abril";
        break;
    case 5:
        $nombre="Mayo";
        break;
    case 6:
        $nombre="Junio";
        break;
    case 7:
        $nombre="Julio";
        break;
    case 8:
        $nombre="Agosto";
        break;
    case 9:
        $nombre="Septiembre";
        break;
    case 10:
        $nombre="Octubre";
        break;
    case 11:
        $nombre="Noviembre";
        break;
    case 12:
        $nombre="Diciembre";
        break;
    default:
        $nombre="Mes no valido";

}
*/

switch ($mes) {
    case 1:
        $nombre= "Enero";
    case 3:
        $nombre= $nombre==""? "Marzo":$nombre;
    case 5:
      $nombre=  $nombre==""? "Mayo":$nombre;
    case 7:
      $nombre=  $nombre==""? "Julio":$nombre;
    case 8:
      $nombre=  $nombre==""? "Agosto":$nombre;
    case 10:
      $nombre=  $nombre==""? "Octubre":$nombre;
    case 12:
        $nombre=  $nombre==""? "Diciembre":$nombre;
        $dias="Tiene 30 dias";
        break;
    case 2:
        $nombre= "Febrero";
        $dias="tiene 29 o 28 dias";
        break;
    case 4:
        $nombre= $nombre==""? "Abril":$nombre;
    case 6:
        $nombre= $nombre==""? "Junio":$nombre;
    case 9:
        $nombre=  $nombre==""? "Septiembre":$nombre;
    case 11:
        $nombre=  $nombre==""? "Noviembre ":$nombre;
        $dias="Tiene 31 dias";
        break;
    default:
        $nombre= "No existe";
        $dias="Es incorrecto";
        break;
}
echo   "<h1>El mes $mes tiene por nombre $nombre y $dias</h1>";

?>
