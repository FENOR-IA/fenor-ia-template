# fenor-ia-templates

Templates oficiais da plataforma Fenor.

## Templates disponíveis

| Template | Descrição |
|----------|-----------|
| `base`   | Login e dashboard. Ponto de partida para qualquer app. |
| `crm`    | Gestão de clientes, serviços e financeiro. |

## Estrutura de cada template

```
template-nome/
├── fenor.json       ← metadados (nome, versão, idioma)
├── CLAUDE.md        ← contexto para o Claude Code
├── database/
│   └── init.sql    ← schema inicial do banco
├── front/
│   ├── index.php   ← roteador principal
│   ├── .htaccess
│   └── assets/
│       ├── css/
│       └── js/
├── src/
│   ├── Auth/
│   ├── Config/
│   └── Controllers/
└── views/
```

## Atualizar templates na VPS

```bash
fenor templates update
```

Ou diretamente:

```bash
cd /etc/fenor/templates && git pull
```
