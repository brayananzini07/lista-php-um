<?php

function ordenarNomes ($nomes){
$vetor = explode("," $nomes);
$lista = array_map("trim", $lista);
sort($lista);
return $lista;
}

$nomes = "Marlon, Carlos, José, Patrick, Josias";
$resultado + ordenarNomes($nomes);
print_r (resultado);

?>