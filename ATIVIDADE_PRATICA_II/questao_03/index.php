<?php
$produtos = [];

for ($i = 0; $i < 4; $i++) {
    $nome = readline("Digite o nome do produto: ");
    $quantidade = (int) readline("Digite a quantidade: ");
    $preco = (float) readline("Digite o preço unitário: ");
    $total = $quantidade * $preco;

    $produtos[] = [
        "nome" => $nome,
        "quantidade" => $quantidade,
        "preco" => $preco,
        "total" => $total
    ];
}

echo "\nTabela de Produtos:\n";
echo "------------------------------------------\n";
echo "Nome\tQuantidade\tPreço\tTotal\n";
echo "------------------------------------------\n";

foreach ($produtos as $p) {
    echo "{$p['nome']}\t{$p['quantidade']}\t\t{$p['preco']}\t{$p['total']}\n";
}
?>