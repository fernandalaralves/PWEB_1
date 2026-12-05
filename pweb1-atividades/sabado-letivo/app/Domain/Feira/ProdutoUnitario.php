<?php

declare(strict_types=1);

namespace App\Domain\Feira;

use InvalidArgumentException;

class ProdutoUnitario extends Produto
{
    public function tipo(): string { return 'por unidade'; }

    public function calcularPreco(float $quantidade): float
    {
        if ($quantidade != floor($quantidade)) {
            throw new InvalidArgumentException('A quantidade deve ser inteira para produtos unitários.');
        }
        return $this->getPreco() * $quantidade;
    }
}