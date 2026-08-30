<?php

$produtos =["teclado", "mouse", "monitor"];
$quantidades = [5, 10, 3];
$precos = [80, 40, 700];

function calcular_valor_estoque($quantidade, $preco)
{ 
    $valor_estoque = $quantidade * $preco;
    return $valor_estoque;
}

for ($i = 0; $i < 3; $i++) {

    $valor_estoque = calcular_valor_estoque($quantidades[$i], $precos[$i]);

    echo "Produto: " . $produtos[$i] . "<br>";
    echo "Quantidade: " . $quantidades[$i] . "<br>";
    echo "Preço: R$ " . $precos[$i] . "<br>";
    echo "Valor em estoque: R$ " . $valor_estoque . "<br><br>";
} 

?>  