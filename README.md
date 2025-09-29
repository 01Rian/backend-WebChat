<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="360" alt="Laravel Logo"></a></p>

## 🚀 Sobre

Aplicação Laravel com funcionalidades de chat em tempo real.

O projeto inclui:

-   Sistema de usuários com autenticação via Sanctum (sessão cookie-based).
-   Chats privados entre usuários.
-   Mensagens em tempo real usando Laravel Reverb para broadcasting.
-   Arquitetura limpa com UseCases, Repositories e Domain Entities.

## ✨ Recursos principais

-   Roteamento rápido e expressivo
-   Injeção de dependências e container de serviços
-   Eloquent ORM para acesso ao banco de dados
-   Migrations para versionamento de esquema
-   Broadcasting para eventos em tempo real

## 📁 Estrutura do projeto (resumo)

-   `app/` - Código da aplicação (Controllers, Models, UseCases, Repositories, etc.)
-   `bootstrap/` - Inicialização do framework e providers
-   `config/` - Arquivos de configuração
-   `database/` - Migrations, seeders e factories
-   `public/` - Entrada pública (index.php, assets)
-   `resources/` - Assets de frontend, views e scripts
-   `routes/` - Definição de rotas (`web.php`, `api.php`, `auth.php`, ...)
-   `tests/` - Testes automatizados (Feature e Unit)

Consulte o código nas pastas acima para mais detalhes.

## 🛠️ Pré-requisitos

-   PHP >= 8.1 (verifique a versão do projeto)
-   Composer
-   Extensões PHP necessárias (p.ex. pdo, mbstring, openssl)
-   Um servidor de banco de dados compatível (MySQL, PostgreSQL, SQLite)

## ⚡ Instalação rápida

1. Clone o repositório:

    ```bash
    git clone <repo-url>
    cd src
    ```

2. Instale dependências com Composer:

    ```bash
    composer install
    ```

3. Copie o arquivo de ambiente e gere a chave:

    ```bash
    cp .env.example .env
    php artisan key:generate
    ```

4. Configure o banco de dados (SQLite por padrão):

    O projeto usa SQLite por padrão. O arquivo `.env.example` já está configurado para isso. Para criar o banco:

    ```bash
    touch database/database.sqlite
    php artisan migrate --seed
    ```

    (Se preferir MySQL/PostgreSQL, ajuste as variáveis `DB_*` no `.env`).

5. Execute o servidor de desenvolvimento:

    ```bash
    php artisan serve
    ```

6. (Opcional) Para broadcasting em tempo real, inicie o Reverb:

    ```bash
    php artisan reverb:start
    ```

## 🐋 Desenvolvimento com Docker (Dev Container)

Este projeto inclui configuração para Dev Container, permitindo desenvolvimento consistente com Docker.

### Pré-requisitos

-   Docker e Docker Compose instalados.
-   VS Code com extensão "Dev Containers".

### Como usar

1. Abra o projeto no VS Code.
2. Quando solicitado, clique em "Reopen in Container" (ou Command Palette > Dev Containers: Reopen in Container).
3. O container será construído automaticamente com PHP 8.2, MariaDB e Node.js.
4. Após a criação, o VS Code estará dentro do container, com volumes montados.

### Configuração incluída

-   **PHP 8.2** com extensões necessárias (pdo, mysql, mbstring, etc.).
-   **MariaDB 10.11** como banco de dados (porta host 3307, container 3306).
-   **Node.js** para assets frontend.
-   Portas expostas: 8000 (Laravel), 8088 (Reverb).
-   Volumes: código fonte montado em `/workspace/src`.

### Após abrir no container

1. Instale dependências (já executado no post-create, mas confirme):
    ```bash
    composer install
    ```
2. Gere a chave da app:
    ```bash
    php artisan key:generate
    ```
3. Configure o `.env` (o container usa MariaDB, ajuste se necessário):
    ```bash
    cp .env.example .env
    # Edite .env para DB_CONNECTION=mysql, DB_HOST=mariadb, etc.
    ```
4. Rode migrations:
    ```bash
    php artisan migrate --seed
    ```
5. Inicie o servidor:
    ```bash
    php artisan serve --host=0.0.0.0 --port=8000
    ```
6. (Opcional) Inicie Reverb para broadcasting:
    ```bash
    php artisan reverb:start --host=0.0.0.0 --port=8088
    ```

### Acesso

-   Laravel: http://localhost:8000
-   MariaDB: localhost:3307 (user: laravel, pass: secret)

Se não usar VS Code, rode manualmente: `docker compose -f .devcontainer/docker-compose.yml up -d` e conecte-se ao container com `docker compose exec`.

## 🛡️ Autenticação (Sanctum — sessão via cookies)

Este projeto usa o modelo de autenticação por sessão compatível com Laravel Sanctum (SPA cookie-based). Em resumo:

-   O frontend solicita primeiro o cookie CSRF: GET `/sanctum/csrf-cookie`.
-   Envia credenciais para a rota web de login: POST `/login` (email + password). O servidor cria a sessão e retorna 204.
-   O Laravel define cookies de sessão e o cookie `XSRF-TOKEN`; chamadas subsequentes aos endpoints protegidos (`auth:sanctum`) incluem o token CSRF (navegadores e axios/fetch podem enviar automaticamente quando `credentials: 'include'`).
-   Logout: POST `/logout` — invalida a sessão.

Notas rápidas: use HTTPS em produção e configure corretamente os domínios e SameSite para os cookies.

### Rotas de autenticação (web)

-   POST `/register` — payload: `name`, `email`, `password`, `password_confirmation` (resposta: 201 com dados do usuário)
-   POST `/login` — payload: `email`, `password`, `remember` (opcional) (resposta: 204 no sucesso)
-   POST `/logout` — sem payload (resposta: 204)

## 📡 Rotas API e exemplos de payloads

As rotas da API estão protegidas com o middleware `auth:sanctum` (prefix `/api`). Abaixo um resumo das rotas implementadas e exemplos de payloads.

Usuarios

-   GET `/api/users` — listar usuários (exclui o usuário logado)
-   GET `/api/users/me` — dados do usuário autenticado
-   GET `/api/users/{id}` — ver usuário (apenas o próprio usuário pode consultar seu id)
-   PUT `/api/users/{id}` — atualizar (payload exemplo abaixo)
-   DELETE `/api/users/{id}` — deletar

Payloads de exemplo (JSON):

```json
{
    "name": "João Silva",
    "email": "joao@example.com",
    "password": "secret123",
    "password_confirmation": "secret123"
}
```

```json
{
    "email": "joao@example.com",
    "password": "secret123",
    "remember": true
}
```

Chats

-   GET `/api/chats` — listar chats do usuário autenticado
-   POST `/api/chats` — criar chat privado entre o usuário autenticado e outro usuário
    -   Payload: `user_id` (ID do outro participante)
-   GET `/api/chats/{chat}` — detalhes do chat (usuarios + mensagens)
-   DELETE `/api/chats/{chat}` — deletar chat

Exemplo payload para criar chat:

```json
{ "user_id": 2 }
```

Mensagens

-   GET `/api/chats/{chat}/messages` — listar mensagens de um chat (apenas se for participante)
-   POST `/api/chats/{chat}/messages` — criar mensagem
    -   Payload: `content` (string)
-   DELETE `/api/chats/{chat}/messages/{message}` — deletar mensagem (apenas autor pode deletar)

Exemplo payload para criar mensagem:

```json
{ "content": "Olá, tudo bem?" }
```

Observações de validação/autorizações (implementadas no servidor):

-   `POST /api/chats` valida que `user_id` exista e seja diferente do usuário autenticado.
-   `POST /api/chats/{chat}/messages` valida que `content` seja string não vazia.
-   Usuários só podem acessar chats dos quais fazem parte; só podem deletar suas próprias mensagens.

### Como autenticar a partir de um frontend (exemplo com fetch)

1. Obter cookie CSRF:

```js
await fetch("/sanctum/csrf-cookie", { credentials: "include" });
```

2. Fazer login (mantendo cookies):

```js
await fetch("/login", {
    method: "POST",
    credentials: "include",
    headers: { "Content-Type": "application/json" },
    body: JSON.stringify({
        email: "joao@example.com",
        password: "secret123",
        passwordConfirmation: "secret123",
    }),
});
```

3. Chamar a API protegida (browser cuidará do envio dos cookies e do XSRF token):

```js
await fetch("/api/chats", { credentials: "include" });
```

## 📡 Broadcasting em tempo real (Reverb)

O projeto usa Laravel Reverb para broadcasting de eventos em tempo real, como criação/deleção de chats e mensagens. Eventos são disparados via WebSockets.

Para habilitar:

-   Inicie o servidor Reverb: `php artisan reverb:start`
-   Configure o frontend para conectar ao WebSocket (porta 8080 por padrão).
-   Eventos disponíveis: `ChatCreated`, `ChatDeleted`, `MessageCreated`, `MessageDeleted`.
