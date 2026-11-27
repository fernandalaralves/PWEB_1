<?php
namespace App\Domain;

class ProdutoPorPeso extends Produto {
    public function getDescricao(): string {
        return "Produto por Peso (kg)";
    }
}