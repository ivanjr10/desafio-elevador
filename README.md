# Desafio Elevador FIFO

Implementação de um elevador que processa chamadas de andares em ordem
FIFO (First In, First Out) utilizando a estrutura nativa `SplQueue` do
PHP.

------------------------------------------------------------------------

## Tecnologias

-   PHP 8.4
-   Laravel
-   Docker
-   PHPUnit

------------------------------------------------------------------------

## Objetivo

Simular o funcionamento de um elevador que recebe chamadas de andares e
as processa exatamente na ordem em que foram solicitadas.

A lógica principal foi isolada na camada de domínio, garantindo
separação de responsabilidades e facilidade de testes.

------------------------------------------------------------------------

## Requisitos

-   Docker
-   Docker Compose

------------------------------------------------------------------------

## Configuração

``` bash
cp .env.example .env
docker compose run --rm artisan key:generate
```

------------------------------------------------------------------------

## Executar simulação

``` bash
docker compose run --rm artisan elevator:simulate
```

Simulação personalizada:

``` bash
docker compose run --rm artisan elevator:simulate 10 --calls=2,5,1,0
```

------------------------------------------------------------------------

## Executar testes

``` bash
docker compose run --rm artisan test
```

------------------------------------------------------------------------

## Decisões de Arquitetura

-   Lógica de domínio isolada em `app/Domain/Elevator`
-   Validação de entrada feita na camada de command
-   Regras de negócio protegidas dentro do domínio
-   Exceções específicas para estados inválidos
-   Uso de `SplQueue` para garantir FIFO
-   Command Artisan como interface de execução

------------------------------------------------------------------------

## Regras do Domínio

-   Elevador inicia no andar **0**
-   Capacidade deve ser maior que **0**
-   Andares devem ser números inteiros não negativos
-   Chamadas são processadas em ordem FIFO
-   A fila interna não pode ser alterada externamente

------------------------------------------------------------------------

## Estrutura

    app/
     └── Domain/
         └── Elevator/
             ├── Elevator.php
             ├── ElevatorInterface.php
             └── Exceptions/

    app/Console/Commands/
     └── ElevatorSimulateCommand.php

    tests/Unit/Domain/Elevator/
     └── ElevatorTest.php

------------------------------------------------------------------------

## Observação

O projeto foi estruturado com foco em organização, testabilidade e
previsibilidade de comportamento, simulando um cenário próximo ao
desenvolvimento real.
