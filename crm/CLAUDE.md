# Template CRM — Contexto para o Claude

## O que este app tem

Este app foi criado a partir do template **crm** do Fenor. Ele inclui:

- **Login** com sessão PHP (`/entrar`)
- **Dashboard** com resumo financeiro e clientes recentes (`/`)
- **Clientes** — CRUD completo: listar, criar, editar, ver detalhe, excluir (`/clientes`)
- **Usuários** — gerenciamento de acesso, apenas admins (`/usuarios`)
- **Financeiro** — lançamentos de receita e despesa vinculados a clientes (`/financeiro`)

## Banco de dados

Tabelas já criadas:

| Tabela | Descrição |
|--------|-----------|
| `users` | Usuários do sistema (admin / user) |
| `customers` | Clientes com nome, e-mail, telefone, CPF/CNPJ, endereço |
| `transactions` | Lançamentos financeiros (income / expense), status (pending / paid / cancelled) |

## Estrutura

```
front/
├── index.php        ← roteador principal com todas as rotas
└── assets/

src/Controllers/
├── AuthController.php
├── DashboardController.php
├── ClientesController.php   ← listar, criar, editar, ver, excluir
└── UsuariosController.php   ← listar, criar, editar (apenas admin)

views/
├── layout.php         ← sidebar com links: Painel, Clientes, Financeiro, Usuários
├── dashboard.php      ← cards de resumo + clientes recentes + lançamentos recentes
├── clientes/
│   ├── lista.php
│   ├── formulario.php
│   └── detalhe.php
└── usuarios/
    ├── lista.php
    └── formulario.php
```

## Como estender

- **Novo módulo** (ex: Serviços): siga o padrão do `ClientesController` — tabela, controller, rotas, views
- **Campo novo** em clientes: adicione na tabela via Adminer, atualize `ClientesController` e os formulários
- **Relatórios**: crie `RelatoriosController` com queries agregadas e uma view com tabela/gráfico

## Regras

- Nunca commitar o arquivo `.env`
- Banco: schema isolado, use apenas as credenciais do `.env`
- Verificar `Session::isAdmin()` para rotas administrativas
- Senhas: sempre `password_hash()` / `password_verify()`
