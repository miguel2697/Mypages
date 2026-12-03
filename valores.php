<?php
$titulo= "Lo que el viento se llevo";
$decripcion= "Una peli para reir o llorar";

/**@lang HTML */
//esto es un heredoc
$frase=<<<'HTML'
<table border="solid 1px blue">
<tr>
<th>
$titulo
</th>
</tr>
<tr>
<td>
$decripcion
</td>
</tr>

</table>


HTML;

echo $frase;