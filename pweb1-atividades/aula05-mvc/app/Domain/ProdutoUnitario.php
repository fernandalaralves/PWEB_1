<?php
namespace App\Domain;

class ProdutoUnitario extends Produto {
    public function getDescricao(): string {
        return "Produto Unitário";
    }
}