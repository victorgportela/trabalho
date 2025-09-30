<?php

require_once __DIR__ . '/src/BoletoInterface.php';
require_once __DIR__ . '/src/BoletoAbstrato.php';
require_once __DIR__ . '/src/BoletoBancoBrasil.php';
require_once __DIR__ . '/src/BoletoComJurosInterface.php';
require_once __DIR__ . '/src/BoletoItau.php';

function demoBB(): void {
    $bb = new BoletoBancoBrasil(15.50, '2025-06-30');
    echo "BB código barras: " . $bb->gerarCodigoBarras() . PHP_EOL; // 001155020250630
    echo $bb->renderizar('html') . PHP_EOL;
    echo $bb->renderizar('pdf') . PHP_EOL;
    echo 'BB válido? ' . ($bb->validar() ? 'sim' : 'não') . PHP_EOL;
}

function demoItau(): void {
    $itau = new BoletoItau(100.00, '2025-12-31');
    echo "Itaú código barras: " . $itau->gerarCodigoBarras() . PHP_EOL;
    echo $itau->renderizar('html') . PHP_EOL;
    echo $itau->renderizar('pdf') . PHP_EOL;
    echo 'Itaú válido? ' . ($itau->validar() ? 'sim' : 'não') . PHP_EOL;

    if ($itau instanceof BoletoComJurosInterface) {
        $itau->aplicarJuros(2.5); // +2.5%
        echo "Após juros 2.5%: R$ " . number_format($itau->getValor(), 2, ',', '.') . PHP_EOL;
    }
}

// Execução de demonstração

demoBB();

echo str_repeat('-', 40) . PHP_EOL;

demoItau();
