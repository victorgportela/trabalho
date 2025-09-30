# Explicação Simplificada

Este arquivo explica de forma direta o que foi feito nas Partes 1, 2 e 3. Referências aos arquivos estão na pasta `TRABALHO/`.

## Parte 1: Conceitos

- **[O que é a `BoletoInterface`?]**
  - Arquivo: `src/BoletoInterface.php`
  - É uma “lista de obrigatórios” que todo boleto precisa ter: `gerarCodigoBarras()`, `validar()` e `renderizar($formato)`.
  - Por que usar? Assim o seu sistema pode trabalhar com boletos de bancos diferentes da mesma forma (polimorfismo) e o código fica menos dependente de classes específicas.

- **[Por que `BoletoAbstrato` é abstrata?]**
  - Arquivo: `src/BoletoAbstrato.php`
  - Guarda o que é comum (valor, data, getters e o método `renderizar()`), mas deixa partes que mudam por banco para as filhas (os métodos `renderizarHtml()` e `renderizarPdf()`).
  - É abstrata para impedir que alguém crie um boleto “genérico” sem completar essas partes específicas.

- **[Por que `renderizar()` chama métodos abstratos?]**
  - `renderizar('html'|'pdf')` decide o formato em um único lugar.
  - Cada banco só precisa dizer “como” montar o HTML e o PDF.
  - Vantagem: menos repetição e manutenção mais fácil (padrão Template Method).

## Parte 2: Implementação (Banco do Brasil)

- **[Classe `BoletoBancoBrasil`]**
  - Arquivo: `src/BoletoBancoBrasil.php`
  - O que cada método faz:
    - `gerarCodigoBarras()` → monta: `"001" + valor sem vírgula (2 casas) + data em `Ymd`.
      - Ex.: `15.50` e `2025-06-30` → `001155020250630`.
    - `validar()` → checa se `valor > 0` e se a data de vencimento é futura (usa `DateTime`).
    - `renderizarHtml()` → retorna uma string simples de HTML.
    - `renderizarPdf()` → retorna uma string simulando um PDF.

- **[Testar rapidamente]**
  - Arquivo: `index.php` (função `demoBB()`)
  - Rode: `php index.php`

## Parte 3: Desafio (Itaú com juros)

- **[O que mudou?]**
  - Só o Itaú precisa ter juros. Não queremos obrigar os outros bancos a ter isso.

- **[Solução]**
  - Criamos uma interface separada só para juros: `BoletoComJurosInterface` (arquivo `src/BoletoComJurosInterface.php`) com o método `aplicarJuros(float $taxa)`.
  - A classe `BoletoItau` (arquivo `src/BoletoItau.php`) herda de `BoletoAbstrato` e implementa essa interface extra. Assim, apenas quem precisa conhece juros (princípio de Segregação de Interface — SOLID).

- **[Como funciona no Itaú]**
  - `aplicarJuros(2.5)` aumenta o valor em 2,5% e arredonda para 2 casas.
  - Você pode ver um exemplo em `index.php` (função `demoItau()`).

## Onde olhar no código

- Contrato comum: `src/BoletoInterface.php`
- Base compartilhada: `src/BoletoAbstrato.php`
- Banco do Brasil: `src/BoletoBancoBrasil.php`
- Interface de juros (opcional): `src/BoletoComJurosInterface.php`
- Itaú com juros: `src/BoletoItau.php`
- Demonstração: `index.php`

## Resumo rápido

- Interface define “o que todo boleto tem”.
- Classe abstrata guarda o que é comum e impede instanciar sem completar o que falta.
- Cada banco implementa o que é diferente.
- Juros foi separado numa interface própria para não forçar todos os bancos a usarem.
