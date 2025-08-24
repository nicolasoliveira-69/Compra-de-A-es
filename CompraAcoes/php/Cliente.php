<?php
class Cliente {
    private $cpf;
    private $codigoAcao;

    public function __setCpf($cpf) {
        $this->cpf = $cpf;
    }
    public function getCpf() {
        return $this->cpf;
    }
    public function __setCodigoAcao($codigoAcao) {
        $this->codigoAcao = $codigoAcao;
    }
    public function getCodigoAcao() {
        return $this->codigoAcao;
    }
}

class CompraAcao extends Cliente {
    private $quantidade;
    private $valorAcao = 17;
    private const taxaCorretagem = 0.5;

    public function __setQuantidade($quantidade) {
        $this->quantidade = $quantidade;
    }
    public function getQuantidade() {
        return $this->quantidade;
    }

    public function calcularTaxa() {
        return $this->quantidade * $this->valorAcao * self::taxaCorretagem;
    }
    public function calcularTotal() {
        return $this->quantidade * $this->valorAcao + $this->calcularTaxa();
    }

    public function getValorAcao() {
        return $this->valorAcao;
    }

    public function mostrarDetalhes() {
        echo "<h1>Compra de Ações</h1>";
        echo "<p>CPF: " . $this->getCpf() . "</p>";
        echo "<p>Código da Ação: " . $this->getCodigoAcao() . "</p>";
        echo "<p>Quantidade de Ações: " . $this->getQuantidade() . "</p>";
        echo "<p>Valor da Ação: R$ " . $this->getValorAcao() . "</p>";
        $taxa = $this->calcularTaxa();
        echo "<p>Taxa de Compra: R$ " . $taxa . "</p>";
        echo "<p>Total a Pagar: R$ " . $this->calcularTotal() . "</p>";


    }
}

?>