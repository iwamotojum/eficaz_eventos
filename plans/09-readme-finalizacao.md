# Etapa 09 — README, verificação end-to-end e vídeo

## Objetivo
README completo (terceiro diferencial), verificação ponta a ponta e gravação do vídeo de até 5 minutos.

## Pré-requisitos
- Etapas 01–08 concluídas, `composer check` verde dentro do container

## README.md — seções obrigatórias

1. **Sobre o projeto** — 2–3 linhas: gestão de eventos, vaga avaliadora Eficaz Marketing
2. **Stack** — PHP 8.4, Laravel 12, Blade, MySQL 8, Pest, Larastan, Pint, Docker
3. **Requisitos** — Docker e Docker Compose; ou PHP 8.4 + Composer + MySQL para setup local
4. **Setup com Docker (recomendado)** — copiar bloco da Etapa 01 + comandos de bootstrap da Etapa 02
5. **Setup local (sem Docker)** —
   ```
   composer install
   cp .env.example .env
   php artisan key:generate
   php artisan migrate --seed
   php artisan serve
   ```
6. **Rodando testes** — `composer test` (Pest) ou `docker compose exec app composer test`
7. **Qualidade** — `composer pint` e `composer stan`; `composer check` roda tudo
8. **API** — endpoint `GET /api/events` com **exemplo de retorno JSON real** (cole o `curl | jq`)
9. **Usuários de seed** —
   - `creator1@example.com` / `password`
   - `creator2@example.com` / `password`
   - `attendee@example.com` / `password`
10. **Decisões técnicas** — link curto para `PLANEJAMENTO.md` e `plans/`
11. **Estrutura de pastas** — árvore com 1 linha por pasta principal

## Verificação end-to-end final
Executar antes de gravar o vídeo:

1. `docker compose down -v` (banco limpo)
2. `docker compose up -d --build`
3. `docker compose exec app composer install`
4. `docker compose exec app cp .env.example .env`
5. `docker compose exec app php artisan key:generate`
6. `docker compose exec app php artisan migrate --seed`
7. Abrir `http://localhost` no navegador, logar com `creator1`, criar evento, editar, deletar (com modal)
8. Logar com `attendee`, inscrever, ver "Minhas inscrições", cancelar
9. Tentar inscrição duplicada / em lotado / em cancelado / em passado → ver flash de erro
10. Como `creator1`, acessar `/events/{id}/subscribers`
11. `curl http://localhost/api/events | jq .` → conferir JSON
12. `docker compose exec app composer check` → verde

## Roteiro do vídeo (até 5 min)

1. **0:00–0:30** — apresentação: nome, vaga, stack, link do repo
2. **0:30–1:30** — decisões arquiteturais: Services + Exceptions + Policies, por que SOLID importa aqui
3. **1:30–3:00** — demo do fluxo: criar evento, inscrever com outro user, regras de borda (duplicado, lotado, passado), modal de confirmação, filtro
4. **3:00–4:00** — qualidade: `composer check` rodando ao vivo, mostrar testes Pest passando, Larastan 0 erros
5. **4:00–4:30** — API: `curl /api/events` mostrando `subscribers_count`
6. **4:30–5:00** — fechamento: como rodar com Docker em 3 comandos, agradecimento

## Checklist final antes de publicar

- [ ] Repositório **público** no GitHub
- [ ] README renderiza bem na página do repo (preview com badges opcionais)
- [ ] `.env.example` versionado, `.env` no `.gitignore`
- [ ] Histórico de commits limpo (um por etapa, mensagens claras)
- [ ] `composer check` verde no clone fresh
- [ ] Vídeo subido (YouTube unlisted ou Drive), link no README ou no email de entrega
- [ ] `PLANEJAMENTO.md` e `plans/*.md` no repo — mostram processo de pensamento ao avaliador

## Entregáveis
- Link do repositório público
- Link do vídeo
- (Opcional) Link da aplicação rodando se hospedar
