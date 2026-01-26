# Sistema de Gestão de Transações Financeiras

Este é um sistema de gerenciamento de transações desenvolvido em **Laravel 12** como parte de um desafio técnico. O projeto permite o controle de transações financeiras com autenticação de usuários, upload de documentos comprobatórios e exclusão lógica (Soft Deletes).

## 🚀 Funcionalidades

- **Autenticação**: Sistema de login seguro para acesso às transações.
- **CRUD de Transações**: Criação, leitura, edição e exclusão de registros.
- **Upload de Arquivos**: Suporte para anexar comprovantes em PDF ou Imagem (JPG/PNG).
- **Soft Deletes**: As transações excluídas permanecem no banco de dados com uma marcação de tempo, mas não aparecem na listagem principal.
- **Interface Responsiva**: Desenvolvida com Blade e Bootstrap.

## 🛠️ Tecnologias Utilizadas

- **Framework**: Laravel 12
- **Linguagem**: PHP 8.2+
- **Banco de Dados**: SQLite (configurado para facilitar o setup inicial)
- **Frontend**: Blade Templates & Bootstrap 5

## 📦 Requisitos

- PHP >= 8.2
- Composer
- Extensão SQLite habilitada no PHP

## 🔧 Instalação e Configuração

Siga os passos abaixo para rodar o projeto localmente:

1. **Clonar o repositório:**
bash
   git clone [https://github.com/GustavoAlbuq/Laravel-Transacoes.git](https://github.com/GustavoAlbuq/Laravel-Transacoes)


2.**Instalar dependências:**
Bash
composer install

3.**Configurar o ambiente:**
Bash
cp .env.example .env
php artisan key:generate

4.**Preparar o banco de dados (SQLite): Crie o arquivo do banco de dados manualmente:**
Bash
# No Windows (PowerShell)
New-Item -ItemType File -Path database/database.sqlite

# No Linux/Mac ou Git Bash
touch database/database.sqlite
5.**Rodar as migrações:**
Bash
php artisan migrate
6.**Configurar o armazenamento de arquivos:**
Bash
php artisan storage:link
7.**Iniciar o servidor:**
Bash
php artisan serve
O sistema estará disponível em: http://127.0.0.1:8000

👤 Usuário de Teste
Para acessar o sistema, você pode criar um usuário via Tinker ou utilizar um já existente caso tenha rodado algum Seed.

Exemplo via Tinker:

Bash
php artisan tinker
App\Models\User::create(['name' => 'Admin', 'email' => 'admin@teste.com', 'password' => Hash::make('123456')]);
Desenvolvido por [Gustavo Albuquerque]