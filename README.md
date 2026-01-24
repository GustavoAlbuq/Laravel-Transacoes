# API de Transações Financeiras

API REST desenvolvida em Laravel como desafio técnico.
O projeto permite o gerenciamento de usuários e transações financeiras, com operações completas de criação, listagem, atualização e exclusão de dados.

---

## Objetivo do Projeto

- Desenvolver uma API REST funcional
- Trabalhar com Laravel e Eloquent ORM
- Manipular banco de dados relacional
- Testar endpoints utilizando Insomnia
- Utilizar Git e GitHub no versionamento
- Demonstrar entendimento de APIs no contexto profissional

---

## Tecnologias Utilizadas

- PHP 8.x  
- Laravel 10.x  
- SQLite  
- Eloquent ORM  
- Insomnia  
- Git e GitHub  

---

## Como executar o projeto

1. Clonar o repositório  
git clone https://github.com/GustavoAlbuq/Laravel-Transacoes.git

2. Acessar a pasta do projeto  
cd transacoes

3. Instalar as dependências  
composer install

4. Criar o arquivo de ambiente  
cp .env.example .env

5. Gerar a chave da aplicação  
php artisan key:generate

6. Rodar as migrations  
php artisan migrate

7. Iniciar o servidor  
php artisan serve

A aplicação ficará disponível em:  
http://localhost:8000

---

## Testes da API

Os endpoints foram testados utilizando o Insomnia, realizando operações de:

- POST (criação de transações)
- GET (listagem e consulta)
- PUT (atualização)
- DELETE (remoção)

---

## Endpoints Principais

Criar transação  
POST /api/transactions

Exemplo de JSON:

{
  "valor": 150.75,
  "cpf": "12345678901",
  "status": "aprovada",
  "documento": "nota1.pdf",
  "user_id": 1
}

---

Listar todas as transações  
GET /api/transactions

---

Buscar transação por ID  
GET /api/transactions/{id}

---

Atualizar transação  
PUT /api/transactions/{id}

Exemplo:

{
  "valor": 200.00,
  "status": "em_processamento"
}

---

Deletar transação  
DELETE /api/transactions/{id}

---

## Banco de Dados

- Banco utilizado: SQLite
- Tabelas criadas via migrations
- Relacionamento:
  - Um usuário pode ter várias transações
  - Cada transação pertence a um usuário

---

## Observações Técnicas

- Utilização do Eloquent ORM
- Validações aplicadas nas requisições
- Retornos HTTP seguindo boas práticas
- Estrutura organizada seguindo o padrão MVC do Laravel

---

## Considerações Finais

Este projeto foi desenvolvido com foco em aprendizado prático, reforçando conceitos essenciais de backend, APIs REST, banco de dados e versionamento de código, simulando um cenário real de trabalho com suporte e manutenção de APIs.