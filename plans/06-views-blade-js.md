# Etapa 06 — Views Blade mínimas e JavaScript vanilla

## Objetivo
Interface funcional, sem perfumaria, com os 4 comportamentos JS pedidos: modal de confirmação, filtro client-side, validação front, contador de vagas.

## Pré-requisitos
- Etapa 05 concluída — rotas/controllers respondendo

## Princípios
- **Blade puro** — sem Tailwind, sem Alpine, sem componentes decorativos
- CSS único em `public/css/app.css` minimalista (reset leve, tipografia legível, espaçamento, tabela básica, form básico, classe `.btn`, `.btn-danger`, `.alert-success`, `.alert-error`)
- JS único em `public/js/app.js` (ou inline por view quando fizer sentido)
- Layout em uma camada: `layouts/app.blade.php`

## Layout `layouts/app.blade.php`
- `<head>` com `<link rel="stylesheet" href="{{ asset('css/app.css') }}">` e `@stack('scripts')`
- Header: links **Eventos**, **Minhas inscrições** (se auth), **Criar evento** (se auth), **Login/Register** (se guest), **Logout** (se auth)
- Flash messages: bloco que renderiza `session('success')`, `session('error')`, `$errors->all()`
- `@yield('content')`
- `<script src="{{ asset('js/app.js') }}" defer></script>`

## Views

### `events/index.blade.php`
- Input `<input id="event-filter" placeholder="Filtrar por título ou local">`
- Lista de eventos (cards `<div>` ou `<tr>`) com `data-filter="{{ strtolower($e->title.' '.$e->location) }}"`
- Cada item mostra: título, data formatada, local, vagas restantes ou "ilimitado", status badge
- Link para `show`
- Paginação no rodapé

### `events/show.blade.php`
- Título, descrição, criador, data, local, status
- **Contador de vagas**: `<span id="vagas-restantes">…</span>` com `data-event-id` e `data-vagas`
- Botões:
  - Auth + não inscrito + futuro + active + tem vaga → form POST `/events/{id}/subscribe`
  - Auth + inscrito → form DELETE da própria subscription (com `data-confirm="Cancelar inscrição?"`)
  - Auth + criador → links Editar / Deletar (delete com `data-confirm`) / Ver inscritos

### `events/create.blade.php` e `events/edit.blade.php`
- Form com `data-validate` no `<form>`
- Inputs: title, description (textarea), starts_at (datetime-local), location, capacity, status (só no edit)
- Mensagens de erro do `$errors`
- Submit chamando validação JS antes

### `events/subscribers.blade.php`
- Tabela: Nome | Email | Inscrito em
- Total no topo: `{{ count }} inscritos`

### `my-registrations/index.blade.php`
- Lista de subscriptions com link pro evento + botão cancelar (`data-confirm`)

### `partials/confirm-modal.blade.php`
- Markup do modal (overlay + caixa + botões Confirmar/Cancelar) inicialmente oculto
- Incluído no `layouts/app.blade.php`

## JavaScript (`public/js/app.js`)

### 1. Modal de confirmação
- Intercepta `submit` de qualquer form com `data-confirm="mensagem"`
- Mostra modal com a mensagem; só submete de fato após "Confirmar"
- Vanilla JS, sem libs

### 2. Filtro client-side
- Listener `input` em `#event-filter`
- Lê value, normaliza (lowercase, trim), filtra elementos com `data-filter` por `includes()`
- Sem debounce — lista local é pequena

### 3. Validação front
- Forms com `data-validate`
- Bloqueia submit se: campo required vazio, `starts_at <= now()`, capacity < 1
- Mostra erro inline (`<span class="field-error">`) — não substitui validação backend

### 4. Contador de vagas
- Lê `#vagas-restantes[data-vagas]`
- **Decidir na hora**: ou reload simples após inscrição (mais limpo, escopo enxuto), ou fetch leve `/events/{id}` que retorna fragment. **Recomendação**: reload simples — o avaliador só pediu "atualização dinâmica", e o request POST já termina em redirect.

## Arquivos a criar
- `resources/views/layouts/app.blade.php`
- `resources/views/events/{index,show,create,edit,subscribers}.blade.php`
- `resources/views/my-registrations/index.blade.php`
- `resources/views/partials/confirm-modal.blade.php`
- `public/css/app.css`
- `public/js/app.js`
- `resources/views/CLAUDE.md` (regra: Blade puro, sem perfumaria)

## Regras invioláveis
- **Nada** de classes Tailwind ou diretivas Alpine
- CSS e JS **não** passam por build tool — entregues diretos de `public/`
- Modal de confirmação é **único** e reutilizado via `data-confirm`
- Validação JS **não substitui** validação backend (Form Request continua mandando)

## Critérios de aceitação
- [ ] Fluxo manual: criar conta → criar evento → logar com outro user → inscrever → ver em "Minhas inscrições" → cancelar com modal
- [ ] Filtro funciona em `/events`
- [ ] Submit de evento com data passada é bloqueado no front
- [ ] Delete de evento mostra modal antes
- [ ] `composer check` verde (Pint vai olhar Blade? Não, mas Larastan precisa estar limpo)

## Próxima etapa
[07 — API `/api/events`](07-api.md)
