<?php

class BoletoItau extends BoletoAbstrato implements BoletoComJurosInterface
{
    public function gerarCodigoBarras(): string
    {
        // Exemplo ilustrativo (prefixo do Itaú)
        $valorSemSeparadores = number_format($this->valor, 2, '', '');
        $data = new DateTime($this->dataVencimento);
        return '341' . $valorSemSeparadores . $data->format('Ymd');
    }

    public function validar(): bool
    {
        $hoje = new DateTime('today');
        $venc = new DateTime($this->dataVencimento);
        return $this->valor > 0 && $venc > $hoje;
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
        if ($taxa <= 0) {
            return;
        }
        $this->valor *= (1 + ($taxa / 100));
        $this->valor = round($this->valor, 2);
    }
}
