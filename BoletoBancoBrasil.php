<?php

declare(strict_types=1);

require_once 'BoletoAbstrato.php';

class BoletoBancoBrasil extends BoletoAbstrato
{
    /**
     * Métodos Públicos 
     */

    public function gerarCodigoBarras(): string
    {
        // Código do Banco do Brasil é 001
        $valorSemSeparador = number_format($this->valor, 2, '', '');
        $dataYmd = (new DateTime($this->dataVencimento))->format('Ymd');

        return '001' . $valorSemSeparador . $dataYmd;
    }

    public function validar(): bool
    {
        if ($this->valor <= 0) {
            return false;
        }

        // Valida se a data de vencimento é uma data válida
        try {
            $venc = new DateTime($this->dataVencimento);
        } catch (Exception $e) {
            return false;
        }

        // Compara a data de vencimento com a data 
        $hoje = new DateTime();
        $venc->setTime(0, 0, 0);
        $hoje->setTime(0, 0, 0);

        return $venc >= $hoje; // Permite vencimento no dia
    }

    

    protected function renderizarHtml(): string
    {
        return "<div>Boleto Banco do Brasil - R$ {$this->valor} - Venc: {$this->dataVencimento}</div>";
    }

    protected function renderizarPdf(): string
    {
        return "[PDF] Boleto Banco do Brasil - R$ {$this->valor} - Venc: {$this->dataVencimento}";
    }
}
