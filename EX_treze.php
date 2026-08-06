<?php

function criptografarMensagem($texto) {
    $resultado = "";

    for ($i = 0; $i < strlen($texto); $i++) {
        $letra = $texto[$i];

        if (ctype_alpha($letra)) {
            $resultado .= chr(ord($letra) + 3);
        } else {
            $resultado .= $letra;
        }
    }

    return $resultado;
}

function descriptografarMensagem($texto) {
    $resultado = "";

    for ($i = 0; $i < strlen($texto); $i++) {
        $letra = $texto[$i];

        if (ctype_alpha($letra)) {
            $resultado .= chr(ord($letra) - 3);
        } else {
            $resultado .= $letra;
        }
    }

    return $resultado;
}


$mensagem = "ola mundo";

$criptografada = criptografarMensagem($mensagem);
$original = descriptografarMensagem($criptografada);

echo "Original: " . $mensagem . "<br>";
echo "Criptografada: " . $criptografada . "<br>";
echo "Descriptografada: " . $original;

?>