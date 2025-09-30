<?php

class BoletoBancoBrasil extends BoletoAbstrato
{
    public function gerarCodigoBarras(): string
    {
        // "001" + valor sem separadores + data no formato Ymd
        $valorSemSeparadores = number_format($this->valor, 2, '', '');
        $data = new DateTime($this->dataVencimento);
        $dataYmd = $data->format('Ymd');

        return '001' . $valorSemSeparadores . $dataYmd;
    }

    public function validar(): bool
    {
        // valor > 0 e data de vencimento futura (estritamente maior que hoje)
        $hoje = new DateTime('today');
        $venc = new DateTime($this->dataVencimento);
        return $this->valor > 0 && $venc > $hoje;
    }

    protected function renderizarHtml(): string
    {
        return "<div>Boleto BB - R$ {$this->valor} - Venc: {$this->dataVencimento}</div>";
    }

    protected function renderizarPdf(): string
    {
        return "[PDF] Boleto BB - R$ {$this->valor} - Venc: {$this->dataVencimento}";
    }
}
