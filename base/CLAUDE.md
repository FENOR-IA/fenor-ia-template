# Template Base — Contexto para o Claude

## O que este app tem

Este app foi criado a partir do template **base** do Fenor. Ele inclui:

- **Login** com sessão PHP (`/entrar`)
- **Dashboard** em branco pronto para ser construído (`/`)
- **Autenticação** com `Session::isLoggedIn()` e `Session::user()`
- **Banco de dados** com tabela `users` (id, name, email, password_hash, role, active)

## Estrutura

```
front/
├── index.php        ← roteador + autoloader
└── assets/
    ├── css/app.css  ← estilos base
    └── js/app.js    ← scripts base

src/
├── Auth/Session.php
├── Config/Database.php
└── Controllers/
    ├── AuthController.php
    └── DashboardController.php

views/
├── layout.php       ← cabeçalho, sidebar, CSS
├── layout_fim.php   ← fechamento HTML
├── login.php
└── dashboard.php    ← página inicial (vazia)
```

## Como adicionar uma funcionalidade

1. Criar a tabela no banco: adicione um `CREATE TABLE` no `database/init.sql` e rode no Adminer
2. Criar o Controller em `src/Controllers/NomeController.php`
3. Registrar as rotas em `front/index.php`
4. Criar as views em `views/nome/`
5. Adicionar o link na sidebar em `views/layout.php`

## Regras

- Nunca commitar o arquivo `.env`
- Banco: schema isolado, use apenas as credenciais do `.env`
- Senhas: sempre `password_hash()` / `password_verify()`
- Sessão: sempre verificar `Session::isLoggedIn()` antes de expor dados
