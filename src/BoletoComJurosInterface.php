<?php

interface BoletoComJurosInterface
{
    // Atualiza o valor aplicando a taxa percentual (ex.: 2.5 => +2.5%)
    public function aplicarJuros(float $taxa): void;
}
