# Sistema de Boletos Bancários (PHP)

Exemplo simples de POO com Interfaces e Classe Abstrata para emissão de boletos de bancos diferentes.

## Estrutura
- `src/BoletoInterface.php`: contrato comum (`gerarCodigoBarras`, `validar`, `renderizar`).
- `src/BoletoAbstrato.php`: lógica compartilhada, getters e Template Method `renderizar()`.
- `src/BoletoBancoBrasil.php`: implementação do Banco do Brasil.
- `src/BoletoComJurosInterface.php`: contrato específico para aplicação de juros.
- `src/BoletoItau.php`: implementação do Itaú com suporte a juros.
- `index.php`: script de demonstração.

## Executando

Requer PHP 8+.

```bash
php index.php
```

Você verá exemplos de código de barras, renderizações (HTML/PDF simulado) e validação de datas.
