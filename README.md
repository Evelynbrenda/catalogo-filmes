# Catalogo de Filmes

Aplicacao web feita com Laravel para cadastrar, visualizar e favoritar filmes. O projeto possui autenticacao de usuarios, dashboard com busca e filtro por genero, upload de capa e listagem de favoritos.

## Tecnologias

- PHP 8.1+
- Laravel 10
- MySQL
- Node.js + npm
- Vite
- Tailwind CSS

## Pre-requisitos

Antes de comecar, tenha instalado na maquina:

- PHP 8.1 ou superior
- Composer
- Node.js e npm
- MySQL em execucao

## Como baixar o projeto

Clone o repositorio e entre na pasta:

```bash
git clone <URL_DO_REPOSITORIO>
cd catalogo-filmes
```

## Como instalar e configurar

### 1. Instale as dependencias

```bash
composer install
npm install
```

### 2. Configure o arquivo de ambiente

Copie o arquivo de exemplo:

```bash
cp .env.example .env
```

Depois edite o arquivo `.env` com os dados do seu banco MySQL:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=nome_do_banco
DB_USERNAME=seu_usuario
DB_PASSWORD=sua_senha
```

### 3. Gere a chave da aplicacao

```bash
php artisan key:generate
```

### 4. Crie o banco de dados

No MySQL, crie um banco vazio com o mesmo nome configurado no `.env`.

Exemplo:

```sql
CREATE DATABASE catalogo_filmes;
```

### 5. Rode as migrations

```bash
php artisan migrate
```

### 6. Crie o link do storage

Esse passo e importante para que as capas dos filmes aparecam corretamente:

```bash
php artisan storage:link
```

## Como rodar o projeto

Abra dois terminais na pasta do projeto.

No primeiro, suba o servidor Laravel:

```bash
php artisan serve
```

No segundo, rode o Vite:

```bash
npm run dev
```

Depois acesse no navegador:

```text
http://127.0.0.1:8000
```

## Primeiro acesso

- Abra a tela inicial do projeto
- Clique em `Criar conta`
- Cadastre um usuario
- Apos entrar, voce podera cadastrar filmes, enviar capas e marcar favoritos

## Comandos uteis

Rodar os testes:

```bash
php artisan test
```

Gerar build de producao dos assets:

```bash
npm run build
```

## Estrutura basica do fluxo

- `/` exibe a landing page
- `/register` cria conta de usuario
- `/login` faz autenticacao
- `/dashboard` mostra os filmes cadastrados com busca e filtro
- `/movies` permite cadastrar e visualizar filmes

## Observacoes

- O projeto nao vem com seeders prontos para popular o banco automaticamente
- As dependencias `vendor/` e `node_modules/` devem ser instaladas novamente apos clonar o repositorio
- Para upload de imagens funcionar corretamente, o `storage:link` precisa existir

## Possiveis erros comuns

### Erro de permissao no storage

Garanta que as pastas `storage/` e `bootstrap/cache/` tenham permissao de escrita.

### Erro de conexao com banco

Revise no `.env`:

- nome do banco
- usuario
- senha
- host
- porta

### Capa do filme nao aparece

Rode:

```bash
php artisan storage:link
```

