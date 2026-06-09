<?php

declare(strict_types=1);

require_once 'Prioridade.php';
require_once 'Item.php';
require_once 'ListaCompras.php';

$lista = new ListaCompras();

while (true) {
    echo "\n=== 🛒 LISTA DE COMPRAS ===\n";
    echo "1. Adicionar item\n";
    echo "2. Ver lista\n";
    echo "3. Comprar item\n";
    echo "4. Remover item\n";
    echo "0. Sair\n";
    echo "Escolha: ";

    $opcao = trim(fgets(STDIN));

    switch ($opcao) {
        case '1':
            echo "  Nome: ";
            $nome = trim(fgets(STDIN));
            echo "  Categoria (ex: Hortifruti, Limpeza, Laticínios): ";
            $categoria = trim(fgets(STDIN));
            echo "  Prioridade (1=Alta, 2=Média, 3=Baixa): ";
            $prioridade = trim(fgets(STDIN));

            $prioridadeObj = match ($prioridade) {
                '1' => new PrioridadeAlta(),
                '2' => new PrioridadeMedia(),
                '3' => new PrioridadeBaixa(),
                default => new PrioridadeMedia()
            };

            $item = new Item($nome, $categoria, $prioridadeObj);
            $lista->adicionar($item);
            echo "  ✅ Item adicionado!\n";
            break;

        case '2':
            $lista->listar();
            break;

        case '3':
            $lista->listar();
            echo "  Número do item comprado: ";
            $num = (int)trim(fgets(STDIN));
            if ($lista->comprar($num)) {
                echo "  ✅ Marcado como comprado!\n";
            } else {
                echo "  ❌ Número inválido!\n";
            }
            break;

        case '4':
            $lista->listar();
            echo "  Número do item a remover: ";
            $num = (int)trim(fgets(STDIN));
            if ($lista->remover($num)) {
                echo "  🗑️ Item removido!\n";
            } else {
                echo "  ❌ Número inválido!\n";
            }
            break;

        case '0':
            echo "  👋 Até logo!\n";
            exit(0);

        default:
            echo "  ❌ Opção inválida!\n";
    }
}