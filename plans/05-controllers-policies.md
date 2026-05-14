# Etapa 05 — Controllers, Form Requests, Policies e Feature tests

## Objetivo
Camada HTTP fina e bem isolada: controllers que apenas orquestram, validação em Form Requests, autorização em Policies, testes Feature cobrindo o fluxo HTTP completo.

## Pré-requisitos
- Etapa 04 concluída — `SubscriptionService` pronto e testado

## Rotas a implementar (`routes/web.php`)
Conforme tabela do `PLANEJAMENTO.md` (seção Rotas). Resumo:
- `Route::resource('events', EventController::class)`
- `Route::get('/events/{event}/subscribers', [EventSubscribersController::class, 'index'])`
- `Route::post('/events/{event}/subscribe', [SubscriptionController::class, 'store'])`
- `Route::delete('/subscriptions/{subscription}', [SubscriptionController::class, 'destroy'])`
- `Route::get('/my-registrations', [MyRegistrationsController::class, 'index'])`
- `Route::get('/', fn() => redirect('/events'))`

## Controllers

### `EventController` (resource)
- `index`: lista paginada (`paginate(15)`), aberta a guest, ordenada por `starts_at`
- `show`: detalhe + se autenticado e inscrito, mostra botão cancelar; senão botão inscrever
- `create/store`: auth obrigatório; usa `StoreEventRequest`; `user_id` vem de `auth()->id()`
- `edit/update`: auth + Policy `update`; usa `UpdateEventRequest`
- `destroy`: auth + Policy `delete`

### `SubscriptionController`
- `store($event)`: chama `SubscriptionService::subscribe()`, redireciona com flash. Tratar exceções tipadas → flash de erro
- `destroy($subscription)`: Policy + `SubscriptionService::cancel()`

### `MyRegistrationsController`
- `index`: subscriptions do `auth()->user()` com evento eager-loaded

### `EventSubscribersController`
- `index($event)`: Policy `viewSubscribers` (= é criador?), lista users inscritos

## Form Requests
- `StoreEventRequest`: title required|max:255, description required, starts_at required|date|after:now, location required|max:255, capacity nullable|integer|min:1
- `UpdateEventRequest`: mesmas regras + status in:active,cancelled

`authorize()`:
- `StoreEventRequest::authorize` → `true` (rota já é auth)
- `UpdateEventRequest::authorize` → `$this->user()->can('update', $this->route('event'))`

## Policies
- `EventPolicy`:
  - `update(User $u, Event $e)` → `$u->id === $e->user_id`
  - `delete(...)` → idem
  - `viewSubscribers(...)` → idem
- `SubscriptionPolicy`:
  - `delete(User $u, Subscription $s)` → `$u->id === $s->user_id`

Auto-discovery do Laravel 12 dispensa registro manual.

## Tratamento de exceções de domínio
Em `bootstrap/app.php` (Laravel 12) registrar handlers para converter as 4 exceções tipadas em redirect back com `withErrors`. Mensagem visível ao usuário em pt-BR.

## Testes Feature

### `tests/Feature/EventTest.php`
- ✅ criador edita próprio evento (200/302 + dado atualizado)
- ❌ não-criador recebe 403 ao editar
- ✅ criador deleta próprio evento
- ❌ não-criador recebe 403 ao deletar
- ✅ criador acessa `/events/{id}/subscribers`
- ❌ não-criador recebe 403 em subscribers
- ✅ guest vê lista e detalhe; não vê botão criar

### `tests/Feature/SubscriptionTest.php`
- ✅ usuário se inscreve em evento ativo (302 + subscription no banco)
- ❌ segunda inscrição mostra flash de erro de duplicidade
- ❌ inscrição em evento lotado → flash `EventFullException`
- ❌ inscrição em evento cancelado → flash
- ❌ inscrição em evento já iniciado → flash
- ✅ dono cancela própria inscrição
- ❌ não-dono recebe 403 ao cancelar inscrição alheia

## Arquivos a criar
- `app/Http/Controllers/{EventController,SubscriptionController,MyRegistrationsController,EventSubscribersController}.php`
- `app/Http/Requests/{StoreEventRequest,UpdateEventRequest}.php`
- `app/Policies/{EventPolicy,SubscriptionPolicy}.php`
- `routes/web.php` (atualizar)
- `bootstrap/app.php` (handlers de exceções tipadas)
- `tests/Feature/{EventTest,SubscriptionTest}.php`
- `app/Http/Controllers/CLAUDE.md` (controllers finos, sem regra de negócio)

## Regras invioláveis
- Controller **não** contém `if` de autorização — usa Policy
- Controller **não** contém regra de negócio — chama Service
- Form Request faz toda a validação — controller não tem `$request->validate()`
- Nenhum teste Feature mocka o Service — testa de ponta a ponta

## Critérios de aceitação
- [ ] Todos os testes Feature verdes
- [ ] `composer check` verde
- [ ] Tentar acessar `/events/{id}/edit` de outro user retorna 403

## Próxima etapa
[06 — Views Blade e JavaScript inline](06-views-blade-js.md)
