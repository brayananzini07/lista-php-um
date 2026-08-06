<?php

function analisarProdutos($produtos)
{
    $maisCaro = $produtos[0];
    $maisBarato = $produtos[0];
    $soma = 0;

    foreach ($produtos as $produto) {
        if ($produto["preco"] > $maisCaro["preco"]) {
            $maisCaro = $produto;
        }

        if ($produto["preco"] < $maisBarato["preco"]) {
            $maisBarato = $produto;
        }

        $soma += $produto["preco"];
    }

    $media = $soma / count($produtos);

    echo "Produto mais caro: " . $maisCaro["nome"] . " - R$ " . $maisCaro["preco"] . "<br>";
    echo "Produto mais barato: " . $maisBarato["nome"] . " - R$ " . $maisBarato["preco"] . "<br>";
    echo "Média dos preços: R$ " . number_format($media, 2, ",", ".") . "<br><br>";

    $pesquisa = readline("Digite o nome do produto: ");

    $encontrou = false;

    foreach ($produtos as $produto) {
        if (strtolower($produto["nome"]) == strtolower($pesquisa)) {
            echo "Produto encontrado: " . $produto["nome"] . " - R$ " . $produto["preco"] . "<br>";
            $encontrou = true;
        }
    }

    if (!$encontrou) {
        echo "Produto não encontrado.";
    }
}

$produtos = [
    ["nome" => "Arroz", "preco" => 25.90],
    ["nome" => "Feijão", "preco" => 8.50],
    ["nome" => "Leite", "preco" => 6.30],
    ["nome" => "Café", "preco" => 18.00]
];

analisarProdutos($produtos);

?>