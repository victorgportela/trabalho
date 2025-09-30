# Explicação das Questões

Este documento explica as respostas e decisões de projeto referentes às Partes 1, 2 e 3 do enunciado, com referências ao código criado na pasta `TRABALHO/`.

## Parte 1: Conceitos (3,0)

- **[Finalidade da `BoletoInterface`]**
  - Arquivo: `src/BoletoInterface.php`
  - Define o contrato mínimo que todo boleto deve cumprir: `gerarCodigoBarras()`, `validar()` e `renderizar(string $formato)`.
  - Importância:
    - **Polimorfismo**: o código cliente pode manipular diferentes boletos (BB, Itaú, etc.) por meio do mesmo tipo (`BoletoInterface`).
    - **Baixo acoplamento**: dependemos do contrato, não de classes concretas específicas.
    - **Testabilidade**: facilita a criação de mocks e stubs em testes.

- **[Por que `BoletoAbstrato` é `abstract`]**
  - Arquivo: `src/BoletoAbstrato.php`
  - Fornece implementação parcial: propriedades comuns (`$valor`, `$dataVencimento`), getters e o método concreto `renderizar()` que decide o formato.
  - Não pode (nem deve) ser instanciada diretamente, pois requer detalhes específicos por banco nos “ganchos” `renderizarHtml()` e `renderizarPdf()`.
  - Se não fosse `abstract`, poderíamos criar instâncias incompletas sem as implementações específicas, levando a erros em tempo de execução e violando o princípio de especialização.

- **[Vantagem do `renderizar()` delegando a métodos abstratos]**
  - Padrão aplicado: **Template Method**.
  - A lógica comum de seleção de formato fica centralizada em `BoletoAbstrato::renderizar()`; as variações por banco ficam nas subclasses via `renderizarHtml()`/`renderizarPdf()`.
  - Benefícios: reuso, menor duplicação, manutenção simplificada (ex.: para um novo formato, altera-se a base e adicionam-se os ganchos necessários nas subclasses).

## Parte 2: Implementação (5,0)

- **[Classe `BoletoBancoBrasil`]**
  - Arquivo: `src/BoletoBancoBrasil.php`
  - Herda de `BoletoAbstrato` e implementa:
    - `gerarCodigoBarras()`: retorna `"001" + valor sem separadores (2 casas) + data no formato `Ymd`.
      - Ex.: valor `15.50`, vencimento `2025-06-30` → `001155020250630`.
    - `validar()`: verifica `valor > 0` e se a data de vencimento é futura em relação à data atual (usa `DateTime`).
    - `renderizarHtml()` e `renderizarPdf()`: retornos simples conforme o enunciado.
  - Exemplo de uso e validação podem ser vistos em `index.php` (função `demoBB()`).

- **[Notas sobre datas e `DateTime`]**
  - Para comparar datas, foi usada `DateTime`. Consideramos “futuro” como estritamente maior que o dia de hoje (`new DateTime('today')`).

## Parte 3: Extensão – Desafio (2,0)

- **[Requisito]**: apenas o Itaú deve aplicar juros via `aplicarJuros(float $taxa)`.
- **[Solução arquitetural]**: Princípio da Segregação de Interface (ISP/ SOLID).
  - Criamos a interface específica `BoletoComJurosInterface` (arquivo `src/BoletoComJurosInterface.php`) contendo somente `aplicarJuros(float $taxa): void`.
  - Somente classes que precisarem deste comportamento a implementam (no caso, `BoletoItau`).
  - As demais classes (ex.: `BoletoBancoBrasil`) permanecem inalteradas e não são obrigadas a conhecer juros.

- **[Classe `BoletoItau`]**
  - Arquivo: `src/BoletoItau.php`
  - Estende `BoletoAbstrato` e implementa `BoletoComJurosInterface`.
  - Métodos:
    - `gerarCodigoBarras()`: exemplo com prefixo `341` (Itaú) + valor sem separadores + data `Ymd`.
    - `validar()`, `renderizarHtml()`, `renderizarPdf()` semelhantes ao BB, adaptados ao Itaú.
    - `aplicarJuros(float $taxa)`: atualiza o valor aplicando a taxa percentual (ex.: `2.5` → +2,5%), normalizando para 2 casas decimais.

## Demonstração

- Arquivo: `index.php`
  - `demoBB()` mostra geração de código de barras, renderização e validação do Banco do Brasil.
  - `demoItau()` exibe o mesmo fluxo para o Itaú e aplica juros via `BoletoComJurosInterface`.

## Resumo dos Princípios Aplicados

- **[Interfaces e contratos]**: `BoletoInterface` para o contrato comum e `BoletoComJurosInterface` para comportamento opcional.
- **[Herança e reuso]**: `BoletoAbstrato` concentra lógica comum, evitando duplicações.
- **[Classes abstratas e métodos abstratos]**: uso do Template Method em `renderizar()` com ganchos `renderizarHtml()`/`renderizarPdf()`.
- **[Polimorfismo]**: código cliente opera sobre `BoletoInterface` independentemente do banco.
- **[Segregação de Interface (SOLID)]**: juros segregados numa interface específica, implementada apenas por quem precisa (Itaú).
