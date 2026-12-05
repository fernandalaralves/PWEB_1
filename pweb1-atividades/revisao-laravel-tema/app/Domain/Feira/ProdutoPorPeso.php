<?php

declare(strict_types=1);

namespace App\Domain\Feira;

class ProdutoPorPeso extends Produto
{
    public function tipo(): string { return 'por kg'; }

    public function calcularPreco(float $quantidade): float
    {
        return $this->getPreco() * $quantidade;
    }
}