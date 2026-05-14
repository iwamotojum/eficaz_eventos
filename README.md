# Eficaz — Gerenciamento de Eventos

Plataforma de gerenciamento de eventos com inscrições, desenvolvida como projeto avaliador para a vaga de desenvolvedor na Eficaz Marketing. Permite criar, editar e cancelar eventos, gerenciar inscrições com regras de negócio robustas (lotação, duplicidade, status, prazo) e expõe uma API REST pública.

---

## Stack

| Camada | Tecnologia |
|---|---|
| Linguagem | PHP 8.4 |
| Framework | Laravel 12 |
| Front-end | Blade puro + CSS minimalista + JS vanilla |
| Banco (dev/prod) | MySQL 8 |
| Banco (testes) | SQLite in-memory |
| Testes | Pest PHP |
| Análise estática | Larastan nível 8 |
| Formatação | Laravel Pint |
| Ambiente | Docker Compose (app + nginx + mysql) |

---

## Requisitos

**Com Docker (recomendado):**
- Docker Engine 24+
- Docker Compose v2

**Sem Docker:**
- PHP 8.4 com extensões: `pdo_mysql`, `mbstring`, `bcmath`, `intl`, `zip`
- Composer 2
- MySQL 8

---

## Setup com Docker (recomendado)

```bash
# 1. Clone o repositório
git clone <url-do-repo> eficaz && cd eficaz

# 2. Suba os containers
docker compose up -d --build

# 3. Instale dependências
docker compose exec app composer install

# 4. Configure o ambiente
docker compose exec app cp .env.example .env
docker compose exec app php artisan key:generate

# 5. Crie as tabelas e popule com dados de seed
docker compose exec app php artisan migrate --seed

# 6. Compile os assets (opcional — já versionado em public/build)
docker compose exec app npm install && docker compose exec app npm run build
```

Acesse: **http://localhost**

---

## Setup local (sem Docker)

```bash
composer install
cp .env.example .env
# Edite .env com suas credenciais MySQL
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Acesse: **http://localhost:8000**

---

## Rodando os testes

Os testes usam SQLite in-memory — não requerem MySQL em execução.

```bash
# Dentro do container
docker compose exec app composer test

# Ou diretamente (sem Docker)
composer test
```

Output esperado: **52 testes, 131 assertions — verde.**

---

## Qualidade de código

```bash
# Formatar código (Laravel Pint)
docker compose exec app composer pint

# Análise estática (Larastan nível 8)
docker compose exec app composer stan

# Roda Pint + Larastan + Pest de uma vez
docker compose exec app composer check
```

Meta: **0 erros no Larastan, Pint sem diff, todos os testes verdes.**

---

## API REST

Endpoint público (sem autenticação): `GET /api/events`

Retorna eventos paginados com `subscribers_count` e dados do criador.

```bash
curl http://localhost/api/events | jq .
```

Exemplo de retorno:

```json
{
    "data": [
        {
            "id": 3,
            "title": "Hackathon Aberto",
            "description": "Hackathon com vagas disponíveis.",
            "starts_at": "2026-06-07T04:41:02+00:00",
            "location": "Belo Horizonte",
            "capacity": 20,
            "status": "active",
            "subscribers_count": 3,
            "creator": {
                "id": 1,
                "name": "Creator One"
            }
        },
        {
            "id": 2,
            "title": "Workshop de Laravel (lotado)",
            "description": "Workshop com vagas limitadas — todas preenchidas.",
            "starts_at": "2026-06-22T08:15:12+00:00",
            "location": "Rio de Janeiro",
            "capacity": 5,
            "status": "active",
            "subscribers_count": 5,
            "creator": {
                "id": 1,
                "name": "Creator One"
            }
        }
    ],
    "links": {
        "first": "http://localhost/api/events?page=1",
        "last": "http://localhost/api/events?page=1",
        "prev": null,
        "next": null
    },
    "meta": {
        "current_page": 1,
        "from": 1,
        "last_page": 1,
        "per_page": 15,
        "to": 6,
        "total": 6
    }
}
```

---

## Usuários de seed

| E-mail | Senha | Papel |
|---|---|---|
| `creator1@example.com` | `password` | Criador de eventos |
| `creator2@example.com` | `password` | Criador de eventos |
| `attendee@example.com` | `password` | Participante |

Os seeds também criam 6 eventos variados: futuros, com capacidade limitada, um lotado, um cancelado e um já iniciado — cobrindo todos os cenários de validação.

---

## Decisões técnicas

O processo de planejamento e as decisões arquiteturais estão documentados em:

- [`PLANEJAMENTO.md`](plans/PLANEJAMENTO.md) — visão geral, modelagem, rotas e regras de negócio
- [`plans/`](plans/) — plano de execução dividido por etapa (01 a 09)

Destaques:

- **Controllers finos**: toda lógica de inscrição/cancelamento vive em `SubscriptionService`, nunca no controller.
- **Exceções tipadas**: `EventFullException`, `DuplicateSubscriptionException`, `EventNotActiveException`, `EventAlreadyStartedException` — sem retornos `false`/`null` para sinalizar erro.
- **Policies**: `EventPolicy` e `SubscriptionPolicy` centralizam autorização; `authorize()` nos controllers.
- **Form Requests**: validação de input isolada de lógica de negócio.
- **Blade puro**: sem Tailwind, sem Alpine.js — CSS único minimalista processado pelo Vite.
- **Night mode**: tema escuro via CSS custom properties + `localStorage`. Botão "Escuro/Claro" na nav; preferência persiste entre sessões. Script inline no `<head>` evita flash de tema errado (FOUC).
- **Testes SQLite in-memory**: isolamento total, execução em ~5s.

---

## Estrutura de pastas

```
app/
  Exceptions/          # exceções tipadas de negócio
  Http/
    Controllers/       # controllers finos (web + Api/)
    Requests/          # Form Requests com regras de validação
    Resources/         # API Resources (EventResource)
  Models/              # Eloquent — sem regras de negócio
  Policies/            # autorização (EventPolicy, SubscriptionPolicy)
  Services/            # regras de negócio (SubscriptionService)
database/
  migrations/          # schema versionado
  seeders/             # UserSeeder + EventSeeder
plans/                 # planejamento por etapa
resources/
  css/                 # app.css minimalista
  js/                  # app.js vanilla
  views/
    events/            # CRUD de eventos + lista de inscritos
    layouts/           # layout base Blade
    my-registrations/  # "Minhas inscrições"
    partials/          # modal de confirmação JS
routes/
  web.php              # rotas autenticadas e públicas
  api.php              # GET /api/events
tests/
  Feature/             # testes HTTP + banco
  Unit/                # testes de SubscriptionService isolado
```
