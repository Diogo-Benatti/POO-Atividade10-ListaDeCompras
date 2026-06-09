<?php

declare(strict_types=1);

interface PrioridadeInterface
{
    public function getNivel(): int;

    public function getIcone(): string;
}

class PrioridadeAlta implements PrioridadeInterface
{
    public function getNivel(): int
    {
        return 3;
    }

    public function getIcone(): string
    {
        return "🔴";
    }
}

class PrioridadeMedia implements PrioridadeInterface
{
    public function getNivel(): int
    {
        return 2;
    }

    public function getIcone(): string
    {
        return "🟡";
    }
}

class PrioridadeBaixa implements PrioridadeInterface
{
    public function getNivel(): int
    {
        return 1;
    }

    public function getIcone(): string
    {
        return "🟢";
    }
}
