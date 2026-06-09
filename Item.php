<?php

declare(strict_types=1);

class Item
{
    // Promotor de propriedades no construtor
    public function __construct(
        private string              $nome,
        private string              $categoria,  // associação simples
        private PrioridadeInterface $prioridade,  // composição
        private bool                $comprado = false
    )
    {
    }

    public function getNome(): string
    {
        return $this->nome;
    }

    public function getCategoria(): string
    {
        return $this->categoria;
    }

    public function getPrioridade(): PrioridadeInterface
    {
        return $this->prioridade;
    }

    public function isComprado(): bool
    {
        return $this->comprado;
    }

    public function marcarComprado(): void
    {
        $this->comprado = true;
    }

    public function getIconePrioridade(): string
    {
        return $this->prioridade->getIcone();
    }
}
