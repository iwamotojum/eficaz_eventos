# Etapa 02 — Setup inicial do Laravel (rodando dentro do container)

## Objetivo
Esqueleto Laravel 12 + Breeze Blade stripped + ferramentas de qualidade configuradas e `composer check` verde — **tudo executado de dentro do container `app`**, sem instalar PHP/Composer no host.

## Pré-requisitos
- Etapa 01 concluída — `docker compose up -d` rodando com `app`, `nginx`, `mysql`
- Etapa 00 lida — `CLAUDE.md` raiz será criado aqui via `/init`

## Convenção desta etapa
Todos os comandos rodam dentro do container `app`. Para encurtar, considere:

```
alias dx='docker compose exec app'
```

Sempre que esta spec disser `composer …` ou `php artisan …`, leia como `dx composer …` / `dx php artisan …`.

## Passos

1. **Gerar o esqueleto Laravel dentro do container, no diretório montado**:
   ```
   docker compose exec app composer create-project laravel/laravel /tmp/laravel "12.*"
   docker compose exec app sh -c "cp -a /tmp/laravel/. /var/www/html/ && rm -rf /tmp/laravel"
   ```
   Alternativa: parar o `app`, rodar `docker compose run --rm app composer create-project laravel/laravel . "12.*"` (raiz precisa estar vazia exceto pelos arquivos do container), subir de novo.

2. **Ajustar `.env`** para apontar ao MySQL do compose:
   ```
   DB_CONNECTION=mysql
   DB_HOST=mysql
   DB_PORT=3306
   DB_DATABASE=eficaz
   DB_USERNAME=eficaz
   DB_PASSWORD=secret
   APP_URL=http://localhost
   ```
   ```
   dx php artisan key:generate
   dx php artisan migrate
   ```
   Confirmar que `http://localhost` carrega a tela Welcome do Laravel.

3. **Commit inicial**: `git add . && git commit -m "etapa(02): esqueleto Laravel 12 dentro do container"`

4. **Rodar `/init`** no Claude Code e **curar** o `CLAUDE.md` gerado conforme Etapa 00.

5. **Instalar Breeze Blade**:
   ```
   dx composer require laravel/breeze --dev
   dx php artisan breeze:install blade
   ```

6. **Stripping do Breeze**:
   - Remover dependências Tailwind/Vite do `package.json` ou ignorar build (decidir: apagar `package.json`/`vite.config.js` e usar CSS puro, OU manter Vite só pro autoload de CSS minimalista)
   - Limpar `resources/css/app.css` e `resources/js/app.js`
   - Remover classes Tailwind das views de auth — manter HTML/form funcional puro
   - Garantir que login/register/logout funcionam sem assets buildados

7. **Instalar ferramentas dev**:
   ```
   dx composer require --dev pestphp/pest pestphp/pest-plugin-laravel
   dx composer require --dev larastan/larastan
   dx composer require --dev laravel/pint
   dx php artisan pest:install
   ```

8. Configurar `phpstan.neon` (level 8, paths: `app`, `database`, `routes`)
9. Configurar `pint.json` (preset `laravel`)
10. Adicionar scripts no `composer.json`:
    ```json
    "scripts": {
      "test": "pest",
      "stan": "phpstan analyse",
      "pint": "pint",
      "check": ["@pint --test", "@stan", "@test"]
    }
    ```
11. Configurar `phpunit.xml`: `DB_CONNECTION=sqlite`, `DB_DATABASE=:memory:` (testes não usam MySQL)
12. Rodar `dx composer check` — deve passar limpo no esqueleto

## Arquivos a criar/modificar
- `CLAUDE.md` (via `/init`, depois curado)
- `.env` (apontando ao `mysql` do compose) — versionar `.env.example` equivalente
- `phpstan.neon`
- `pint.json`
- `composer.json` (scripts)
- `phpunit.xml` (env de teste)
- `package.json` / `vite.config.js` (limpar ou remover)
- Views de auth do Breeze (despoluir)

## Regras invioláveis
- **Nenhum comando** roda no host — sempre `docker compose exec app …`
- **Não** manter dependências Tailwind/Alpine/qualquer starter kit asset pesado
- **Não** subir o commit da etapa sem `composer check` verde
- Larastan **nível 8**, não rebaixar para silenciar erro — corrigir o código
- `.env` não vai pro git; `.env.example` sim, com os hosts do compose

## Critérios de aceitação
- [ ] `dx composer check` verde
- [ ] `http://localhost` carrega o Laravel (Welcome ou redirect pra login)
- [ ] Login/Register/Logout funcionam sem build de assets
- [ ] `CLAUDE.md` raiz reflete decisões do `PLANEJAMENTO.md`
- [ ] Commit `etapa(02): …` criado

## Verificação
```
dx composer check
curl -s -o /dev/null -w "%{http_code}\n" http://localhost   # 200 ou 302
```

## Próxima etapa
[03 — Modelagem e migrations](03-modelagem-migrations.md)
