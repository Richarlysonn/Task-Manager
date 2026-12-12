# Task Manager

Aplicação web para organizar tarefas pessoais com clareza, prioridades e prazos.

## Sobre o projeto

Cada pessoa pode criar sua conta, cadastrar tarefas e acompanhar a própria rotina em um painel simples. O sistema separa o trabalho em estados, destaca prioridades e envia lembretes sobre prazos próximos ou vencidos.

> **Histórico do projeto:** algumas funcionalidades deste Task Manager foram modificadas a partir da primeira versão do projeto AgendaPro desenvolvido em Laravel. Por isso, o histórico do repositório pode apresentar commits realizados há aproximadamente um mês ou mais.

## Funcionalidades

- Cadastro, login, recuperação de senha e verificação de e-mail
- Gerenciamento de perfil
- Criação, edição, exclusão e conclusão de tarefas
- Tarefas privadas para cada usuário
- Prioridades alta, média e baixa
- Estados a fazer, em andamento e concluída
- Prazos em formato brasileiro
- Anexo de arquivo em tarefas
- Agrupamento das tarefas por data
- Dashboard com quantidade total, pendente e concluída
- Notificações de prazo próximo e prazo vencido
- Interface responsiva com modo claro e escuro

## Tecnologias

- PHP 8.3+
- Laravel 13
- Blade
- Tailwind CSS
- Alpine.js
- Vite
- SQLite
- PHPUnit

## Avisos de prazo

O sistema envia avisos internos e Web Push para prazos próximos ou vencidos:

- Execute `php artisan tasks:send-deadline-notifications` para gerar os avisos manualmente.
- Use `php artisan schedule:work` durante o desenvolvimento para executar a agenda diária às 08h.
- Uma tarefa gera um aviso único quando faltarem 10 dias e outro aviso único quando faltarem 7 dias.
- Quando faltarem 3 dias ou menos, o sistema gera um novo lembrete todos os dias.
- Após o vencimento, o sistema gera um lembrete diário até a tarefa ser concluída.
- Em produção, configure o cron do Laravel para executar `php artisan schedule:run` a cada minuto.
- Ative os avisos no navegador pela tela **Notificações**.
- Web Push exige HTTPS em produção e chaves VAPID configuradas no arquivo `.env`.

## Requisitos

- PHP 8.3 ou superior
- Composer
- Node.js e npm
- Extensão SQLite para PHP

## Instalação

Clone o repositório e acesse a pasta do projeto:

```bash
git clone https://github.com/Richarlysonn/task-manager.git
cd task-manager
```

Instale as dependências PHP e JavaScript:

```bash
composer install
npm install
```

Crie o arquivo de ambiente e gere a chave da aplicação:

```bash
cp .env.example .env
php artisan key:generate
```

No Windows, caso o arquivo SQLite ainda não exista:

```bash
New-Item -ItemType File database/database.sqlite
```

No Linux ou macOS:

```bash
touch database/database.sqlite
```

Configure `DB_CONNECTION=sqlite` no arquivo `.env` e execute as migrações:

```bash
php artisan migrate
```

Crie o link de armazenamento e compile o frontend:

```bash
php artisan storage:link
npm run build
```

Inicie o servidor:

```bash
php artisan serve
```

Acesse `http://127.0.0.1:8000`.

## Desenvolvimento

Para iniciar o frontend com atualização automática:

```bash
npm run dev
```

Para executar todas as verificações em um terminal separado:

```bash
composer run dev
```

## Notificações de prazo

As notificações de tarefas próximas do vencimento ou já vencidas podem ser geradas manualmente por:

```bash
php artisan tasks:send-deadline-notifications
```

## Testes

Execute a suíte de testes:

```bash
php artisan test
```

## Estrutura principal

```text
app/
├── Http/Controllers/    Controladores da aplicação
├── Models/              Modelos e relações do banco
├── Notifications/       Notificações de prazo
resources/views/         Interfaces Blade
routes/web.php           Rotas da aplicação
routes/console.php       Comandos agendados
database/migrations/     Estrutura do banco de dados
tests/Feature/           Testes de funcionalidades
```

## Identificação

- Número do aluno: 39
- Nome completo: Richarlyson Nunes dos Santos
