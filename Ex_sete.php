
<?php

function calcularDesconto(int $valorO)
{

    if ($valorO <= 100) {
        $desconto = 0;
    } else if ($valorO <= 500) {
        $desconto = 10;
    } else if ($valorO <= 1000) {
        $desconto = 20;
    } else {
        $desconto = 30;
    }

    $valorFinal = $valorO * (1 - $desconto / 100);


    echo 'Valor original: R$' . $valorO . '<br>';
    echo 'Desconto : ' . $desconto . '%' . '<br>';
    echo 'Valor Final: R$' . $valorFinal . '<br>';
}



$valorO = 500;
calcularDesconto($valorO);

?>