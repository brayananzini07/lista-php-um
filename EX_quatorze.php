<?php

function estatisticasNumericas($numeros) {

    $soma = 0;
    $pares = 0;
    $impares = 0;
    $maior = $numeros[0];
    $menor = $numeros[0];

    for ($i = 0; $i < count($numeros); $i++) {

        $soma += $numeros[$i];

        if ($numeros[$i] > $maior) {
            $maior = $numeros[$i];
        }

        if ($numeros[$i] < $menor) {
            $menor = $numeros[$i];
        }

        if ($numeros[$i] % 2 == 0) {
            $pares++;
        } else {
            $impares++;
        }
    }

    $media = $soma / count($numeros);

    sort($numeros);

    $mediana = $numeros[floor(count($numeros) / 2)];

    return [
        "Soma" => $soma,
        "Media" => $media,
        "Maior" => $maior,
        "Menor" => $menor,
        "Mediana" => $mediana,
        "Pares" => $pares,
        "Impares" => $impares
    ];
}


$numeros = [5, 8, 10, 3, 7];

$resultado = estatisticasNumericas($numeros);

foreach ($resultado as $nome => $valor) {
    echo $nome . ": " . $valor . "<br>";
}

?>