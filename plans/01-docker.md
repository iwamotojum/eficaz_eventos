# Etapa 01 — Ambiente Docker (app + nginx + mysql) **antes de qualquer código**

## Objetivo
Subir todo o ambiente de desenvolvimento em containers **antes** de instalar Laravel ou qualquer dependência local. Nenhum PHP, Composer ou MySQL precisa existir na máquina host — só Docker e Docker Compose. Esta etapa também é o primeiro diferencial entregue.

## Pré-requisitos
- Docker Engine + Docker Compose v2 instalados no host
- Etapa 00 lida

## Estrutura

```
Dockerfile
docker-compose.yml
.dockerignore
docker/
  nginx/default.conf
  php/php.ini        (opcional)
```

Nenhum código Laravel existe ainda — o esqueleto será criado na Etapa 02 **de dentro do container**.

## `Dockerfile` (app, php-fpm 8.4)
- Base: `php:8.4-fpm-alpine`
- Extensões: `pdo_mysql`, `mbstring`, `bcmath`, `intl`, `zip`, `opcache`
- Instalar **Composer** copiando de `composer:2` (multi-stage) ou via installer oficial
- Instalar `git`, `unzip`, `icu-dev`, `libzip-dev`, `oniguruma-dev` (deps das extensões)
- WORKDIR `/var/www/html`
- Usuário não-root (`www-data`) para evitar arquivos pertencentes a `root` no working dir montado
- **Não** fazer `COPY` do código nem `composer install` neste estágio — em dev o código vem por volume. Um stage de produção (opcional) pode copiar e otimizar depois.

## `docker-compose.yml`
Três serviços:

### `app`
- build: `.` (com args `UID`/`GID` para casar com o host — ver "Permissões")
- volumes: `.:/var/www/html`
- working_dir: `/var/www/html`
- env: `DB_CONNECTION=mysql`, `DB_HOST=mysql`, `DB_PORT=3306`, `DB_DATABASE=eficaz`, `DB_USERNAME=eficaz`, `DB_PASSWORD=secret`
- depends_on: `mysql` com `condition: service_healthy`
- user: `www-data`

### `nginx`
- image: `nginx:alpine`
- ports: `80:80`
- volumes: `.:/var/www/html`, `./docker/nginx/default.conf:/etc/nginx/conf.d/default.conf`
- depends_on: `app`

### `mysql`
- image: `mysql:8.0`
- env: `MYSQL_DATABASE=eficaz`, `MYSQL_USER=eficaz`, `MYSQL_PASSWORD=secret`, `MYSQL_ROOT_PASSWORD=root`
- volumes: `mysql-data:/var/lib/mysql`
- ports: `3306:3306` (opcional, p/ DBeaver)
- healthcheck: `mysqladmin ping`

Volume nomeado `mysql-data`.

## `docker/nginx/default.conf`
Vhost padrão Laravel: root `/var/www/html/public`, `try_files $uri /index.php?$query_string`, `fastcgi_pass app:9000`.

## `.dockerignore`
Mínimo: `.git`, `node_modules`, `vendor`, `.env`, `storage/logs/*`, `tests/coverage`.

## Permissões (WSL/Linux)
- Build do `app` com `ARG UID/GID` recebendo o UID/GID do host, recriando o user `www-data` com esses IDs — assim arquivos gerados pelo container (`composer create-project`, `artisan make:*`) aparecem no host com seu usuário, sem `chown` manual.
- No `docker-compose.yml`: `build: { context: ., args: { UID: "${UID:-1000}", GID: "${GID:-1000}" } }`.

## Build inicial
```
docker compose build
docker compose up -d
docker compose ps          # confirmar app + nginx + mysql up
```

Neste ponto **não há Laravel ainda** — `http://localhost` retorna 404 do nginx (esperado). O `app` está pronto pra rodar `composer create-project` na Etapa 02.

## Atalho recomendado (opcional)
Criar um alias para encurtar comandos repetitivos:

```
alias dx='docker compose exec app'
# uso: dx composer install / dx php artisan migrate / dx composer check
```

Documentar no README quando chegar na Etapa 09.

## Arquivos a criar
- `Dockerfile`
- `docker-compose.yml`
- `.dockerignore`
- `docker/nginx/default.conf`
- (opcional) `docker/php/php.ini`
- `docker/CLAUDE.md` (regra: extensões fixas; não rodar como root; volume nomeado para mysql)

## Regras invioláveis
- **Nada** é instalado no host além de Docker
- **Não** colocar credenciais reais no compose — apenas placeholders
- `mysql-data` deve ser volume **nomeado**, nunca bind — evita lixo no repo
- UID/GID do container deve bater com o do host pra não criar arquivos `root` no working dir
- Extensões PHP listadas explicitamente no Dockerfile — não adicionar sem necessidade comprovada

## Critérios de aceitação
- [ ] `docker compose build` conclui sem erro
- [ ] `docker compose up -d` sobe os 3 serviços e o healthcheck do mysql fica `healthy`
- [ ] `docker compose exec app php -v` mostra **PHP 8.4**
- [ ] `docker compose exec app composer --version` funciona
- [ ] `docker compose exec app php -m | grep -E 'pdo_mysql|mbstring|bcmath|intl|zip'` lista todas
- [ ] Arquivos criados pelo container aparecem no host com o usuário do host (não `root`)
- [ ] Commit `etapa(01): ambiente docker (php-fpm 8.4 + nginx + mysql 8)` criado

## Verificação
```
docker compose build
docker compose up -d
docker compose exec app php -v
docker compose exec app composer --version
docker compose exec mysql mysqladmin ping -h localhost -uroot -proot
```

## Próxima etapa
[02 — Setup inicial do Laravel (dentro do container)](02-setup-inicial.md)
