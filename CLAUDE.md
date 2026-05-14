# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Projeto

**Eficaz** — plataforma de gerenciamento de eventos com inscrições. Stack: PHP 8.4, Laravel 12, Blade puro, MySQL 8 em produção/dev, SQLite in-memory em testes.

## Regra de ouro: tudo dentro do container

Nenhum comando roda no host. Use sempre:

```bash
docker compose exec app <comando>
```

Atalho sugerido: `alias dx='docker compose exec app'`

## Comandos canônicos

```bash
# Subir ambiente
docker compose up -d

# Qualidade (Pint + Larastan + Pest) — deve passar antes de todo commit
docker compose exec app composer check

# Individualmente
docker compose exec app composer pint        # formatar código
docker compose exec app composer stan        # análise estática (nível 8)
docker compose exec app composer test        # testes Pest

# Rodar um único teste
docker compose exec app php artisan test --filter "nome do teste"

# Migrações
docker compose exec app php artisan migrate
docker compose exec app php artisan migrate:fresh --seed

# Tinker
docker compose exec app php artisan tinker
```

## Arquitetura

```
app/
  Http/
    Controllers/   # finos: validação via FormRequest, autorização via Policy, lógica via Service
    Requests/      # Form Requests com regras de validação
  Models/          # Eloquent — sem regras de negócio
  Services/        # regras de negócio (ex: SubscriptionService)
  Policies/        # autorização
  Exceptions/      # exceções tipadas (ex: EventFullException)
resources/
  views/           # Blade puro — sem Tailwind, sem Alpine, sem componentes JS pesados
  css/app.css      # CSS minimalista (processado por Vite)
  js/app.js        # JS mínimo
public/
  build/           # assets compilados pelo Vite (não versionar)
tests/
  Feature/         # testes de integração com HTTP + banco
  Unit/            # testes unitários de Services e lógicas isoladas
```

## Convenções invioláveis

- **Blade puro**: sem Tailwind, sem Alpine.js, sem qualquer kit de UI pesado. CSS único processado pelo Vite em `resources/css/app.css`.
- **Controllers finos**: nunca Eloquent direto em controller para regras de inscrição/cancelamento — usar Service.
- **Services lançam exceções tipadas**: nunca retornar `false`/`null` para sinalizar erro — lançar `App\Exceptions\*Exception`.
- **Testes Pest**: sempre `use RefreshDatabase`. Nomes em pt-BR: `it('não permite inscrição duplicada')`. Feature em `tests/Feature`, Unit em `tests/Unit`.
- **Larastan nível 8**: não rebaixar para silenciar erro — corrigir o código.
- **Commit por etapa**: somente após `composer check` verde. Formato: `etapa(NN): descrição`.

## Banco de dados

- **Dev/produção**: MySQL 8 via container `mysql` (host `mysql`, banco `eficaz`, usuário `eficaz`, senha `secret`)
- **Testes**: SQLite in-memory (configurado em `phpunit.xml` — não requer container MySQL)
- MySQL não expõe porta no host por padrão; descomente no `docker-compose.yml` se precisar de DBeaver

## API REST

Rota base: `/api/events` — documentada na etapa 07.
