# Etapa 03 — Modelagem, migrations, models e factories

## Objetivo
Estrutura de dados pronta no banco e nos Models Eloquent, com factories cobrindo cenários de teste das próximas etapas.

## Pré-requisitos
- Etapa 02 concluída com `composer check` verde dentro do container

## Modelagem

### `events`
| Coluna | Tipo | Notas |
|---|---|---|
| id | bigIncrements | |
| user_id | foreignId → users | onDelete cascade |
| title | string | |
| description | text | |
| starts_at | datetime | índice |
| location | string | |
| capacity | unsignedInteger nullable | null = ilimitado |
| status | enum(`active`,`cancelled`) | default `active` |
| timestamps | | |

Índices: `user_id`, `starts_at`.

### `subscriptions`
| Coluna | Tipo | Notas |
|---|---|---|
| id | bigIncrements | |
| user_id | foreignId → users | onDelete cascade |
| event_id | foreignId → events | onDelete cascade |
| subscribed_at | datetime | |
| timestamps | | |

**Unique composto** `(user_id, event_id)` — garante "sem inscrição duplicada" no nível do banco.

## Models

### `Event`
- `$fillable`: title, description, starts_at, location, capacity, status, user_id
- `$casts`: `starts_at => datetime`, `status => string`
- Relations: `creator()` → belongsTo User; `subscriptions()` → hasMany; `subscribers()` → hasManyThrough/`belongsToMany` (decidir; provavelmente `hasMany` simples)
- Scopes úteis: `scopeActive()`, `scopeFuture()`
- Helper: `isFull()`, `hasStarted()`, `isCancelled()` — **sem regras de negócio aqui**, só conveniência sobre estado do próprio model

### `Subscription`
- `$fillable`: user_id, event_id, subscribed_at
- `$casts`: `subscribed_at => datetime`
- Relations: `user()`, `event()`

### `User` (Breeze padrão)
- Adicionar `events()` (hasMany) e `subscriptions()` (hasMany)

## Factories
- `EventFactory`: gera evento futuro, `active`, sem capacity. States: `cancelled()`, `past()`, `withCapacity(int)`, `full()` (cria N inscrições)
- `SubscriptionFactory`: requer user + event

## Arquivos a criar/modificar
- `database/migrations/*_create_events_table.php`
- `database/migrations/*_create_subscriptions_table.php`
- `app/Models/Event.php`, `Subscription.php`, `User.php`
- `database/factories/EventFactory.php`, `SubscriptionFactory.php`

## Regras invioláveis
- Unique composto `(user_id, event_id)` **obrigatório** — é a defesa final contra duplicidade
- Não adicionar soft deletes — escopo enxuto
- Helpers de estado nos models são read-only; **não** chamar `save()` neles

## Critérios de aceitação
- [ ] `php artisan migrate:fresh` cria tabelas sem erro
- [ ] Tentar inserir duas subscriptions com mesmo `(user_id, event_id)` no tinker dispara erro de constraint
- [ ] `EventFactory::new()->cancelled()->create()` produz evento com `status = cancelled`
- [ ] `composer check` verde

## Verificação
```
php artisan migrate:fresh
php artisan tinker
>>> $u = \App\Models\User::factory()->create();
>>> $e = \App\Models\Event::factory()->for($u, 'creator')->create();
>>> \App\Models\Subscription::factory()->for($u)->for($e)->create();
>>> \App\Models\Subscription::factory()->for($u)->for($e)->create(); // deve falhar
```

## Próxima etapa
[04 — Regras de negócio e Services](04-regras-negocio-services.md)
