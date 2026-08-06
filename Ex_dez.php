<?php

function calcularMedia($notas)
{
    $maior = max($notas);
    $menor = min($notas)
    $media = array_sum($notas) / count($notas);

    if ($media >= 7) {
        $situação = "Aprovado";
    } elseif ($media >= 5) {
        $situação = "recuperação";
    } else {
        $situacao = "Reprovado";
    }

    return [
        "maior" => $maior,
        "menor" => $menor,
        "media" => $media,
        "situacao" => $situacao
    ];

    }

    $notas = [8.5, 7.0, 6.5, 9.0];
    $resultado + calcularMedia($notas);

echo "Maior nota: " . $resultado["Maior nota"] . "<br>";
echo "Menor nota: " . $resultado["Menor nota"] . "<br>";
echo "Média: " . $resultado["Média"] . "<br>";
echo "Situação final: " . $resultado["Situação"];

?>

