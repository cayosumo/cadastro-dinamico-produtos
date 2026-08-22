# 📦 Cadastro Dinâmico de Produtos (PHP)

O usuário informa **quantos** produtos quer cadastrar, e o sistema gera esse número exato de formulários automaticamente. No final, todos os produtos são exibidos em uma tabela.

## O que este projeto demonstra

- Geração **dinâmica** de campos de formulário com um loop `for` em PHP.
- Uso de **arrays de input** (`name="campo[]"`) para agrupar múltiplos valores do mesmo tipo.
- Processamento de arrays vindos do `$_POST` com `foreach`.
- Fluxo de 3 páginas: quantidade → formulário gerado → resultado final.

## Como rodar localmente

1. Tenha o PHP instalado (`php -v` para conferir).
2. Na pasta do projeto, rode:
   ```bash
   php -S localhost:8000
   ```
3. Acesse `http://localhost:8000` no navegador.

## Estrutura

```
index.html      → tela 1: pergunta quantos produtos cadastrar
cadastro.php     → tela 2: gera os formulários dinamicamente
impressao.php    → tela 3: mostra a tabela com todos os produtos
```

## Observação

Projeto de estudo focado em manipulação de arrays de formulário em PHP. Não persiste dados em banco — é só o ciclo de request/response de um único envio.
