# Docker — Regras do Ambiente

## Extensões PHP
As extensões instaladas no `Dockerfile` são fixas: `pdo_mysql`, `mbstring`, `bcmath`, `intl`, `zip`, `opcache`.
Não adicionar novas extensões sem necessidade comprovada e aprovação.

## Usuário
O container `app` nunca roda como `root`. O `www-data` é recriado com o UID/GID do host via `ARG UID/GID`
para que arquivos gerados pelo container (composer, artisan) apareçam no host com o usuário correto.

## Volume MySQL
O dado do MySQL é sempre em volume **nomeado** (`mysql-data`), nunca bind mount.
Isso evita lixo no repositório e conflitos de permissão.

## Credenciais
Nenhuma credencial real no `docker-compose.yml`. Os valores de dev (`secret`, `root`) são placeholders.
Produção usa variáveis de ambiente externas ou secrets do orquestrador.
