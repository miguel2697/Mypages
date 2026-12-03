<?php


//valores enteros
$var=5;
var_dump($var);
echo "<br />";

//valores reales
$var=1.1;
var_dump($var);
echo "<br />";

//valores string
$var="hola";

var_dump($var);
echo "<br />";

//valores null
$var=null;
var_dump($var);
echo "<br />";

//valores booleanos
$var=true;
var_dump($var);
echo "<br />";
//valores booleanos
$var=false;
var_dump($var);
echo "<br />";

//valores arrays
$var= [1,2,"Maria",[1,2,3],true,false,null];
var_dump($var);

//valores de tipo objeto
class persona
{
    public $nombre;

    public $edad;


}

$var1 = new persona();
var_dump($var1);






?>
