<?php

require_once 'BoletoInterface.php';

abstract class BoletoAbstrato implements BoletoInterface {
    protected float $valor;
    protected string $dataVencimento;

    public function __construct(float $valor, string $dataVencimento) {
        $this->valor = $valor;
        $this->dataVencimento = $dataVencimento;
    }

    public function getValor(): float {
        return $this->valor;
    }

    public function getDataVencimento(): string {
        return $this->dataVencimento;
    }

    public function renderizar(string $formato): string {
        switch ($formato) {
            case 'html':
                return $this->renderizarHtml();
            case 'pdf':
                return $this->renderizarPdf();
            default:
                throw new InvalidArgumentException("Formato não suportado: $formato");
        }
    }

    // obrigatórios nas subclasses
    abstract protected function renderizarHtml(): string;
    abstract protected function renderizarPdf(): string;
}
