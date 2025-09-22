<?php
 
require_once 'BoletoAbstrato.php';
require_once 'JurosAplicavelInterface.php';

class BoletoItau extends BoletoAbstrato implements JurosAplicavelInterface
{
    public function gerarCodigoBarras(): string
    {
        $valorSemSeparador = number_format($this->valor, 2, '', '');
        $dataYmd = (new DateTime($this->dataVencimento))->format('Ymd');
        return '341' . $valorSemSeparador . $dataYmd;
    }

    public function validar(): bool
    {
        if ($this->valor <= 0) return false;

        try {
            $venc = new DateTime($this->dataVencimento);
        } catch (Exception $e) {
            return false;
        }

        $hoje = new DateTime();
        $venc->setTime(0,0,0);
        $hoje->setTime(0,0,0);

        return $venc > $hoje;
    }

    protected function renderizarHtml(): string
    {
        return "<div>Boleto Itaú - R$ {$this->valor} - Venc: {$this->dataVencimento}</div>";
    }

    protected function renderizarPdf(): string
    {
        return "[PDF] Boleto Itaú - R$ {$this->valor} - Venc: {$this->dataVencimento}";
    }

    public function aplicarJuros(float $taxa): void
    {
        if ($taxa < 0) {
            throw new InvalidArgumentException("Taxa de juros inválida");
        }
        $this->valor = round($this->valor * (1 + $taxa / 100), 2);
    }
}
