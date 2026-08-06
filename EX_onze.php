<?php

function formatarTexto($texto)
{
    echo "Texto original: " . $texto . "<br><br>";

    echo "Maiúsculas: " . mb_strtoupper($texto, "UTF-8") . "<br>";
    echo "Minúsculas: " . mb_strtolower($texto, "UTF-8") . "<br>";
    echo "Primeira letra de cada palavra: " . mb_convert_case($texto, MB_CASE_TITLE, "UTF-8") . "<br>";
    echo "Quantidade de caracteres: " . mb_strlen($texto, "UTF-8");
}

$texto = "programação em php é muito top";

formatarTexto($texto);

?>