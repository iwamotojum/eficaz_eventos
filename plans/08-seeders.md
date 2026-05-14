# Etapa 08 — Seeders

## Objetivo
Dados realistas para o avaliador rodar `migrate --seed` e ver o sistema funcionando imediatamente, incluindo casos de borda das regras de negócio.

## Pré-requisitos
- Etapas 03 e 04 concluídas — factories e regras prontas

## `UserSeeder`
3 usuários com senha conhecida (`password`):
- `creator1@example.com` — dono de 3 eventos
- `creator2@example.com` — dono de 2 eventos
- `attendee@example.com` — não cria, só se inscreve

## `EventSeeder`
Cerca de 6 eventos cobrindo todos os estados:
1. Futuro, ativo, sem capacity — `creator1`
2. Futuro, ativo, capacity 5, com 5 inscrições (lotado para testar `EventFullException`) — `creator1`
3. Futuro, ativo, capacity 20, com 3 inscrições — `creator1`
4. Futuro, **cancelado** — `creator2`
5. **Passado** (starts_at < now) — `creator2` (para testar `EventAlreadyStartedException`)
6. Futuro, ativo, sem capacity, com `attendee` já inscrito — para testar duplicidade

## `DatabaseSeeder`
```php
$this->call([UserSeeder::class, EventSeeder::class]);
```

## Arquivos a criar
- `database/seeders/UserSeeder.php`
- `database/seeders/EventSeeder.php`
- `database/seeders/DatabaseSeeder.php` (atualizar)

## Regras invioláveis
- Senhas iguais para todos os 3 users (facilitar avaliação) — documentar no README
- Não usar `Hash::make` cru em loop quente — `User::factory()` já cuida
- Seeder **não** chama `SubscriptionService` (evita acoplamento) — cria subscriptions direto via factory

## Critérios de aceitação
- [ ] `php artisan migrate:fresh --seed` roda sem erro
- [ ] Login com `creator1@example.com` / `password` funciona
- [ ] Lista `/events` mostra os 6 eventos
- [ ] Há ao menos 1 evento lotado, 1 cancelado, 1 passado
- [ ] `composer check` verde

## Próxima etapa
[09 — README e finalização](09-readme-finalizacao.md)
