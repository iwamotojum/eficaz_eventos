# Etapas de execução

Quebra do `PLANEJAMENTO.md` em fases sequenciais. Execute em ordem; cada etapa termina com `composer check` verde e um commit dedicado.

| # | Arquivo | Objetivo |
|---|---|---|
| 00 | [00-uso-claude.md](00-uso-claude.md) | Como usar o Claude Code, `/init`, contextos por pasta e Spec-Driven Development |
| 01 | [01-docker.md](01-docker.md) | Ambiente Docker (app + nginx + mysql) — **nada instalado no host** |
| 02 | [02-setup-inicial.md](02-setup-inicial.md) | Laravel 12 + Breeze stripped + Pest/Larastan/Pint (rodando dentro do container) |
| 03 | [03-modelagem-migrations.md](03-modelagem-migrations.md) | Migrations, Models, Factories |
| 04 | [04-regras-negocio-services.md](04-regras-negocio-services.md) | `SubscriptionService` + Exceptions (TDD) |
| 05 | [05-controllers-policies.md](05-controllers-policies.md) | Controllers, Form Requests, Policies, Feature tests |
| 06 | [06-views-blade-js.md](06-views-blade-js.md) | Views Blade mínimas + JS vanilla |
| 07 | [07-api.md](07-api.md) | `GET /api/events` + Resource + teste |
| 08 | [08-seeders.md](08-seeders.md) | UserSeeder + EventSeeder |
| 09 | [09-readme-finalizacao.md](09-readme-finalizacao.md) | README, verificação end-to-end, vídeo |
