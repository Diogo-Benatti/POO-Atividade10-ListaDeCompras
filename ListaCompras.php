<?php
declare(strict_types=1);

class ListaCompras {
    private array $itens = [];  // agregação (itens existem sem a lista)

    public function adicionar(Item $item): void {
        $this->itens[] = $item;
    }

    public function listar(): void {
        if (empty($this->itens)) {
            echo "  📭 Lista vazia!\n";
            return;
        }

        // Ordena por prioridade (polimorfismo)
        usort($this->itens, fn($a, $b) =>
            $b->getPrioridade()->getNivel() - $a->getPrioridade()->getNivel()
        );

        foreach ($this->itens as $i => $item) {
            $status = $item->isComprado() ? "✅" : "⬜";
            echo "  " . ($i+1) . ". $status {$item->getIconePrioridade()} {$item->getNome()} [{$item->getCategoria()}]\n";
        }
    }

    public function comprar(int $indice): bool {
        if (!isset($this->itens[$indice - 1])) return false;
        $this->itens[$indice - 1]->marcarComprado();
        return true;
    }

    public function remover(int $indice): bool {
        if (!isset($this->itens[$indice - 1])) return false;
        array_splice($this->itens, $indice - 1, 1);
        return true;
    }
}