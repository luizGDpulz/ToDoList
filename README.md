## Tailwind CSS em produção

Para usar Tailwind CSS em produção:

1. Instale Tailwind via npm:
	```sh
	npm install -D tailwindcss
	npx tailwindcss init
	```
2. Crie um arquivo `input.css` com:
	```css
	@tailwind base;
	@tailwind components;
	@tailwind utilities;
	```
3. Compile para `public/styles.css`:
	```sh
	npx tailwindcss -i ./input.css -o ./public/styles.css --minify
	```
4. Remova o `<script src="https://cdn.tailwindcss.com">` do HTML e use `<link href="/public/styles.css" rel="stylesheet">`.

Veja mais em: https://tailwindcss.com/docs/installation
# To-Do List App (PHP + MySQL + Tailwind)

Aplicativo simples de Lista de Tarefas para trabalho acadêmico. Backend em PHP 8+, banco MySQL, frontend em HTML/CSS/JS com Tailwind CDN. API RESTful JSON.

## Como executar localmente

1. **Requisitos:** PHP 8+, MySQL
2. **Crie o banco e tabela:**
	```sql
	CREATE DATABASE todo_db;
	USE todo_db;
	SOURCE database/schema.mysql.sql;
	```
3. **Configure conexão MySQL:**
	Edite `api/tasks.php` e defina as credenciais:
	```php
	$config = [
	  'host' => 'localhost',
	  'dbname' => 'todo_db',
	  'user' => 'seu_usuario',
	  'pass' => 'sua_senha'
	];
	$model = new TaskModel($config);
	```
4. **Execute a migration:**
	```sh
	php database/migrate.php
	```
5. **Inicie o servidor PHP:**
	```sh
	php -S localhost:8000 -t public
	```
6. **Acesse o app:**
	Abra [http://localhost:8000](http://localhost:8000) no navegador.

## Deploy em servidor Apache

Inclua o arquivo `.htaccess` na raiz do projeto para redirecionar todas as requisições para `public/index.html`:
```
RewriteEngine On
RewriteCond %{REQUEST_FILENAME} !-f
RewriteCond %{REQUEST_FILENAME} !-d
RewriteRule ^(.*)$ /public/index.html [L]
```

## Estrutura do projeto

```
/database/schema.mysql.sql   # Schema MySQL
/database/migrate.php        # Migration MySQL
/public/index.html           # Frontend
/public/app.js               # JS do cliente
/public/favicon.ico          # Ícone
/api/index.php               # Roteador simples
/api/tasks.php               # API REST
/src/Database.php            # Classe de conexão PDO
/src/TaskModel.php           # Model de tarefas
/.htaccess                   # Redirecionamento Apache
/tests/curl_examples.txt     # Exemplos de uso da API
```
## Endpoints da API

- `GET /api/tasks` — Lista todas as tarefas
- `GET /api/tasks/{id}` — Retorna tarefa específica
- `POST /api/tasks` — Cria nova tarefa (JSON: `{title, description}`)
- `PUT /api/tasks/{id}` — Atualiza título/descrição
- `PATCH /api/tasks/{id}/toggle` — Alterna concluído
- `DELETE /api/tasks/{id}` — Remove tarefa

**Formato de resposta:**
```json
{
	"success": true,
	"data": [ ... ]
}
```
Ou, em caso de erro:
```json
{
	"success": false,
	"message": "..."
}
```
- [x] Banco MySQL criado e versionado
- Persistência em MySQL
## Testes com curl

Veja exemplos em `/tests/curl_examples.txt`:

```
curl -X POST http://localhost:8000/api/tasks -H "Content-Type: application/json" -d '{"title":"Teste","description":"Primeira tarefa"}'
curl http://localhost:8000/api/tasks
curl -X PATCH http://localhost:8000/api/tasks/1/toggle
curl -X DELETE http://localhost:8000/api/tasks/1
```

## Possíveis melhorias

- Filtro: mostrar só "Ativas" / "Concluídas" / "Todas"
- Ordenação por data
- Contador de tarefas pendentes
- Login/autenticação
- Testes unitários PHP (PHPUnit)

## Observações

- Use commits curtos e descritivos (ex: `feat(api): create tasks endpoints`)
- Branch principal: `main`
- Não exponha erros sensíveis na API
- Projeto pronto para entrega no Classroom
# To-Do List App (PHP + MySQL/SQLite + Tailwind)

Aplicativo simples de Lista de Tarefas para trabalho acadêmico. Backend em PHP 8+, banco MySQL (ou SQLite), frontend em HTML/CSS/JS com Tailwind CDN. API RESTful JSON.

## Como executar localmente

### Usando SQLite (padrão)
1. **Requisitos:** PHP 8+, SQLite3
2. **Inicialize o banco de dados:**
	```sh
	sqlite3 database/todo.db < database/schema.sql
	```
	(Ou apenas rode o servidor, o banco será criado automaticamente na primeira execução.)
3. **Inicie o servidor PHP:**
	```sh
	php -S localhost:8000 -t public
	```
4. **Acesse o app:**
	Abra [http://localhost:8000](http://localhost:8000) no navegador.

### Usando MySQL (opcional)
1. **Requisitos:** PHP 8+, MySQL
2. **Crie o banco e tabela:**
	```sql
	CREATE DATABASE todo_db;
	USE todo_db;
	SOURCE database/schema.mysql.sql;
	```
3. **Configure conexão MySQL:**
	Edite `api/tasks.php` e substitua a linha de SQLite por:
	```php
	$config = [
	  'host' => 'localhost',
	  'dbname' => 'todo_db',
	  'user' => 'seu_usuario',
	  'pass' => 'sua_senha'
	];
	$model = new TaskModel($config);
	```
4. **Inicie o servidor PHP:**
	```sh
	php -S localhost:8000 -t public
	```
5. **Acesse o app:**
	Abra [http://localhost:8000](http://localhost:8000) no navegador.

## Estrutura do projeto

```
/database/schema.sql         # Schema SQLite
/database/schema.mysql.sql   # Schema MySQL
/database/todo.db            # Banco gerado (SQLite)
/public/index.html           # Frontend
/public/app.js               # JS do cliente
/public/favicon.ico          # Ícone
/api/index.php               # Roteador simples
/api/tasks.php               # API REST
/src/Database.php            # Classe de conexão PDO
/src/TaskModel.php           # Model de tarefas
/tests/curl_examples.txt     # Exemplos de uso da API
```

## Endpoints da API

- `GET /api/tasks` — Lista todas as tarefas
- `GET /api/tasks/{id}` — Retorna tarefa específica
- `POST /api/tasks` — Cria nova tarefa (JSON: `{title, description}`)
- `PUT /api/tasks/{id}` — Atualiza título/descrição
- `PATCH /api/tasks/{id}/toggle` — Alterna concluído
- `DELETE /api/tasks/{id}` — Remove tarefa

**Formato de resposta:**
```json
{
  "success": true,
  "data": [ ... ]
}
```
Ou, em caso de erro:
```json
{
  "success": false,
  "message": "..."
}
```

## Critérios de aceitação

- [x] Código roda localmente com PHP embutido
- [x] CRUD básico funcionando (adicionar, marcar, remover)
- [x] Front consome API via fetch
- [x] Banco MySQL criado e versionado
- [x] README com instruções claras
- [x] Projeto organizado e versionado

## Testes com curl

Veja exemplos em `/tests/curl_examples.txt`:

```
curl -X POST http://localhost:8000/api/tasks -H "Content-Type: application/json" -d '{"title":"Teste","description":"Primeira tarefa"}'
curl http://localhost:8000/api/tasks
curl -X PATCH http://localhost:8000/api/tasks/1/toggle
curl -X DELETE http://localhost:8000/api/tasks/1
```

## Possíveis melhorias

- Filtro: mostrar só "Ativas" / "Concluídas" / "Todas"
- Ordenação por data
- Contador de tarefas pendentes
- Persistência em MySQL
- Login/autenticação
- Testes unitários PHP (PHPUnit)

## Observações

- Use commits curtos e descritivos (ex: `feat(api): create tasks endpoints`)
- Branch principal: `main`
- Não exponha erros sensíveis na API
- Projeto pronto para entrega no Classroom
# ToDoList