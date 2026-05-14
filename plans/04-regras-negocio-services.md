# Etapa 04 — Regras de negócio, Services e Exceptions (TDD)

## Objetivo
Coração da aplicação: `SubscriptionService` com todas as regras de inscrição/cancelamento cobertas por testes Pest **escritos antes** do service.

## Pré-requisitos
- Etapa 03 concluída — models e factories prontos

## Fluxo recomendado (Spec-Driven + TDD)
1. **Primeiro**: escrever `tests/Unit/SubscriptionServiceTest.php` com todos os casos abaixo, deixando-os vermelhos
2. **Depois**: criar as exceções tipadas
3. **Depois**: implementar `SubscriptionService` até o teste ficar verde
4. Refatorar com `composer check` rodando

## Exceções tipadas (`app/Exceptions/`)
- `DuplicateSubscriptionException`
- `EventFullException`
- `EventNotActiveException`
- `EventAlreadyStartedException`

Todas estendem `\DomainException` (ou `\RuntimeException`). Cada uma com mensagem default em pt-BR clara para o usuário final. **Sem** lógica de HTTP aqui — conversão para status code é responsabilidade do Handler ou do Controller.

## `SubscriptionService`

### `subscribe(User $user, Event $event): Subscription`
Em ordem (ordem importa para mensagens consistentes):
1. `$event->status === 'cancelled'` → `EventNotActiveException`
2. `$event->starts_at <= now()` → `EventAlreadyStartedException`
3. `$event->capacity !== null && $event->subscriptions()->count() >= $event->capacity` → `EventFullException`
4. Subscription existente `(user_id, event_id)` → `DuplicateSubscriptionException`
5. Criar subscription com `subscribed_at = now()`

A constraint unique do banco é a verdade final — capturar `QueryException` por unique violation e converter para `DuplicateSubscriptionException` evita race condition entre check e insert.

### `cancel(User $user, Subscription $sub): void`
- Autorização via Policy (não duplicar `if` aqui)
- `$sub->delete()`

## Testes (`tests/Unit/SubscriptionServiceTest.php`)

Casos a cobrir:
- ✅ inscreve usuário em evento ativo futuro com vagas
- ❌ `DuplicateSubscriptionException` em segunda tentativa do mesmo user
- ❌ `EventFullException` quando atinge capacity
- ❌ `EventNotActiveException` em evento `cancelled`
- ❌ `EventAlreadyStartedException` em evento com `starts_at <= now()`
- ✅ `cancel()` remove subscription
- ✅ capacity nula = ilimitado (não lança `EventFullException`)

Nomes em pt-BR: `it('não permite inscrição duplicada')`, etc.

## Arquivos a criar
- `app/Services/SubscriptionService.php`
- `app/Exceptions/DuplicateSubscriptionException.php`
- `app/Exceptions/EventFullException.php`
- `app/Exceptions/EventNotActiveException.php`
- `app/Exceptions/EventAlreadyStartedException.php`
- `tests/Unit/SubscriptionServiceTest.php`
- `app/Services/CLAUDE.md` (regra: Services lançam exceções tipadas, não retornam false/null)

## Regras invioláveis
- Service **não** retorna `false`/`null` para sinalizar erro — sempre exceção tipada
- Controller **nunca** chama Eloquent direto para inscrever/cancelar — sempre via Service
- Ordem das validações é parte do contrato — não reordenar sem atualizar testes
- Capturar `QueryException` de unique violation e relançar como `DuplicateSubscriptionException`

## Critérios de aceitação
- [ ] Todos os testes Unit verdes
- [ ] `composer check` verde
- [ ] Cada exceção testada explicitamente com `expect(fn() => …)->toThrow(…)`

## Próxima etapa
[05 — Controllers, Form Requests, Policies e Feature tests](05-controllers-policies.md)
