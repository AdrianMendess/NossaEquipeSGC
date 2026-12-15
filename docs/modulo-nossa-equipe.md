# Módulo Nossa Equipe — Documentação Simplificada

Este documento resume, de forma direta, como o módulo **Nossa Equipe** (`/equipe`) funciona, quais arquivos o compõem e como os dados trafegam da tela até o banco de dados.

---

## Visão Geral

O módulo **Nossa Equipe** permite **listar, buscar, cadastrar, visualizar, editar, alternar status de publicação e excluir** integrantes da equipe.

Ele segue a arquitetura em camadas do projeto e exige usuário autenticado em todas as rotas (`AuthMiddleware`):

```
Requisição HTTP
   │
   ▼
Router + AuthMiddleware   → direciona /equipe/* apenas para usuários logados
   │
   ▼
EquipeController          → valida Request, trata upload de foto e chama o Service
   │
   ▼
EquipeService             → aplica regras de negócio e executa em transação
   │
   ▼
AuditoriaEquipe           → decorator que registra logs de create/update/delete
   │
   ▼
EquipeRepository          → executa SQL via PDO na tabela tb_equipe
```

---

## Onde Ficam os Arquivos

| Camada | Arquivo | Responsabilidade |
| :--- | :--- | :--- |
| **Rotas** | `src/routes/modulos/equipe.php` | Mapeia as URLs `/equipe/*` para o controller |
| **Dependências (DI)** | `src/config/dependencies/modulos/equipe.php` | Conecta Repository + Auditoria + Service + Controller |
| **Controller** | `src/App/Http/Controllers/EquipeController.php` | Recebe requisições, processa upload e retorna views/redirects |
| **Validação** | `src/App/Http/Requests/EquipeRequest.php` | Valida foto, nome, cargo, versão e status |
| **DTOs** | `src/App/Dto/Equipe/CriarEquipeDto.php` e `EditEquipeDto.php` | Transportam dados validados para o service |
| **Service** | `src/App/Services/EquipeService.php` (interface `IEquipeService`) | Regras de criação, edição, exclusão e troca de foto |
| **Auditoria** | `src/App/Services/Auditoria/AuditoriaEquipe.php` | Registra histórico automático no `IAuditoriaService` |
| **Repository** | `src/App/Infrastructure/Repositories/EquipeRepository.php` (interface `IEquipeRepository`) | Consultas SQL (`tb_equipe`), busca e controle de versão |
| **Model** | `src/App/Models/Equipe.php` | Entidade `Equipe` (gera UUID v7 quando `id` é nulo) |
| **Exceções** | `src/App/Http/Exceptions/Equipe/EquipeException.php` | Erros de domínio (não encontrado, conflito de edição, etc.) |
| **Views** | `src/views/Equipe/` (`index.php`, `criar.php`, `editar.php`, `visualizar.php`) | Telas HTML do módulo |
| **JS da Listagem** | `public/js/equipe/index.js` | Filtro instantâneo por nome, cargo e status |
| **Banco de Dados** | `src/database/base.sql` | Definição da tabela `tb_equipe` |
| **Uploads** | `public/uploads/equipe/` | Pasta onde as fotos enviadas são salvas |

---

## Rotas Disponíveis

Todas as rotas ficam em `src/routes/modulos/equipe.php` e usam `AuthMiddleware`:

| Método | Rota | Ação no `EquipeController` | O que faz |
| :--- | :--- | :--- | :--- |
| `GET` | `/equipe` | `index()` | Lista integrantes com suporte a `?busca=...&status=1\|0&ordem=ASC\|DESC` |
| `GET` | `/equipe/criar` | `criar()` | Exibe o formulário de cadastro |
| `POST` | `/equipe/salvar` | `salvar()` | Valida o formulário, salva a foto e cria o integrante |
| `GET` | `/equipe/visualizar` | `visualizar()` | Exibe os detalhes de um integrante (`?id=...`) |
| `GET` | `/equipe/editar` | `editar()` | Exibe o formulário de edição (`?id=...`) |
| `POST` | `/equipe/atualizar` | `atualizar()` | Valida, substitui a foto (se enviada) e atualiza o registro |
| `POST` | `/equipe/deletar` | `deletar()` | Remove a foto do disco e exclui o integrante do banco |
| `GET` | `/equipe/alternar-status` | `alternarStatus()` | Alterna `status` entre **Publicado** e **Não publicado** (`?id=...`) |

---

## Como Cada Fluxo Funciona

### 1. Listagem, Busca, Filtro por Status e Ordenação (`GET /equipe`)
- `EquipeController::index()` lê `busca`, `status` (`''`, `'1'` = Publicado, `'0'` = Não publicado) e `ordem` (`ASC` ou `DESC`, padrão `DESC`).
- Na tela (`src/views/Equipe/index.php` + `public/js/equipe/index.js`), a busca em `#busca` filtra instantaneamente por nome ou cargo (e submete via `GET` ao pressionar Enter), o select de `status` envia o formulário via `GET` automaticamente, o botão de ordenação usa os ícones `fa-arrow-up-short-wide` / `fa-arrow-down-wide-short` preservando `busca` e `status`, e **Limpar filtros** limpa `busca` e `status`.
- `EquipeRepository::getAll()` filtra por `status` (quando `'0'` ou `'1'`), aplica a busca (quando preenchida) e ordena por `created_at`.
- Quando há termo em `busca`, o repositório pesquisa em `nome` e `cargo` via `LIKE` e também aplica um **mapeamento inverso** de termos amigáveis para os slugs salvos no banco:
  - `dev_frontend` (ex.: *"front-end"*, *"frontend"*)
  - `dev_backend` (ex.: *"back-end"*, *"backend"*)
  - `dev_fullstack` (ex.: *"full stack"*, *"fullstack"*)
  - `infraestrutura` (ex.: *"devops"*, *"infra"*, *"infraestrutura"*)
  - `analista_dados` (ex.: *"analista de dados"*, *"dados"*, *"data"*)

### 2. Cadastro (`GET /equipe/criar` → `POST /equipe/salvar`)
1. `EquipeRequest` valida:
   - `foto`: obrigatória na criação (`jpg`, `png`, `jpeg`, `webp`, máximo `2048` KB / 2 MB);
   - `nome`: obrigatório, entre `3` e `150` caracteres;
   - `cargo`: obrigatório, entre `2` e `100` caracteres.
2. Se válido, `Storage::put()` grava a imagem em `public/uploads/equipe/` com nome aleatório.
3. `CriarEquipeDto` envia os dados para `EquipeService::create()`.
4. O model `Equipe` gera um UUID v7 automaticamente e o registro é criado com `status = true` (**Publicado**) dentro de `Transaction::run()`.

### 3. Edição (`GET /equipe/editar` → `POST /equipe/atualizar`)
1. Na edição, o campo `foto` é opcional (`nullable`).
2. Se uma nova foto for enviada, `Storage::put()` salva a nova imagem e `EquipeService::update()` apaga o arquivo anterior com `Storage::delete()`. Se nenhuma foto for enviada, a foto atual é mantida.
3. **Controle de concorrência (`version`)**: o formulário envia um campo oculto `version`. No banco, o `UPDATE` só atualiza se `id` e `version` baterem (`version = version + 1`). Se outra pessoa tiver alterado o mesmo integrante antes, `EquipeRepository::update()` lança `EquipeException::conflitoDeEdicao()`.

### 4. Exclusão (`POST /equipe/deletar`)
- Na listagem (`src/views/Equipe/index.php`), o botão **Excluir** abre o modal compartilhado (`public/js/modal-excluir.js`), que envia um `POST` com o `id` para `/equipe/deletar`.
- `EquipeService::delete()` verifica se o integrante existe, remove a foto física em `public/uploads/equipe/` (se houver) e executa o `DELETE` dentro de `Transaction::run()`.

### 5. Alternar Status (`GET /equipe/alternar-status?id=...`)
- `EquipeController::alternarStatus()` busca o integrante atual, inverte o booleano `status` (`true` ↔ `false`), monta um `EditEquipeDto` preservando `nome`, `cargo`, `version` e mantendo a foto existente (`foto: null`), e chama `EquipeService::update()`.

---

## Auditoria Automática

No arquivo `src/config/dependencies/modulos/equipe.php`, `IEquipeRepository` é registrado envolvendo `EquipeRepository` com o decorator `AuditoriaEquipe`.

Por isso, toda operação de escrita passa automaticamente pela auditoria sem poluir o `EquipeService`:
- **create**: registra `nome`, `cargo` e `foto` criados;
- **update**: registra os valores `antes` e `depois` (`nome`, `cargo` e `foto`);
- **delete**: registra o `id` do registro removido.

---

## Estrutura no Banco (`tb_equipe`)

Definida em `src/database/base.sql`:

- `id` (`char(36)`, PK): UUID gerado pela aplicação (`Equipe::setId()`).
- `foto` (`varchar(255)`): caminho relativo salvo em `public/` (ex.: `uploads/equipe/<arquivo>`).
- `nome` (`varchar(150)`): nome do integrante.
- `cargo` (`varchar(500)`): slug do cargo (`dev_frontend`, `dev_backend`, `dev_fullstack`, `infraestrutura`, `analista_dados`).
- `status` (`tinyint(1)`): `1` = Publicado, `0` = Não publicado.
- `version` (`int unsigned`): contador de versão para evitar sobrescrita concorrente.
- `created_at` / `updated_at` (`datetime`): datas de criação e atualização.
