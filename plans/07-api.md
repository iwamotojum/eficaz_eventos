# Etapa 07 — API pública `GET /api/events`

## Objetivo
Endpoint REST simples que retorna a lista de eventos com `subscribers_count`, atendendo ao diferencial do enunciado.

## Pré-requisitos
- Etapa 05 concluída — controllers/policies/models funcionando

## Implementação

### Rota (`routes/api.php`)
```php
Route::get('/events', [\App\Http\Controllers\Api\EventApiController::class, 'index']);
```
Sem autenticação. Sem throttle customizado (default do `api` middleware basta).

### `App\Http\Controllers\Api\EventApiController`
- `index()`: `Event::query()->withCount('subscriptions')->orderBy('starts_at')->paginate(15)`
- Retorna `EventResource::collection($eventos)`

### `App\Http\Resources\EventResource`
```php
return [
    'id' => $this->id,
    'title' => $this->title,
    'description' => $this->description,
    'starts_at' => $this->starts_at?->toIso8601String(),
    'location' => $this->location,
    'capacity' => $this->capacity,
    'status' => $this->status,
    'subscribers_count' => $this->subscriptions_count ?? 0,
    'creator' => [
        'id' => $this->creator->id,
        'name' => $this->creator->name,
    ],
];
```

## Teste (`tests/Feature/EventApiTest.php`)
- ✅ `GET /api/events` retorna 200 e estrutura JSON correta
- ✅ `subscribers_count` reflete número real de subscriptions
- ✅ Eventos paginados (verificar chave `data`, `meta`/`links`)
- ✅ Não exige autenticação (sem cookie/token retorna 200)

Use `assertJsonStructure` e `assertJsonPath`.

## Arquivos a criar
- `routes/api.php` (ou ativar via `bootstrap/app.php` se Laravel 12 sem `api.php` por padrão)
- `app/Http/Controllers/Api/EventApiController.php`
- `app/Http/Resources/EventResource.php`
- `tests/Feature/EventApiTest.php`

## Regras invioláveis
- Resource **não** vaza `user_id` cru — expõe objeto `creator` com `name`
- Sem N+1: `withCount` + eager load `creator` (`with('creator')`)
- Endpoint público — não retornar emails de criador nem dados sensíveis

## Critérios de aceitação
- [ ] `curl http://localhost/api/events` retorna JSON paginado
- [ ] `subscribers_count` aparece em cada item
- [ ] Teste Feature verde
- [ ] `composer check` verde
- [ ] README documenta exemplo de retorno (será feito na Etapa 09)

## Verificação
```
curl -s http://localhost/api/events | jq .
```

## Próxima etapa
[08 — Seeders](08-seeders.md)
