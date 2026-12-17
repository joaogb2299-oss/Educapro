# EducaPro

## Sobre o projeto

O **EducaPro** é uma plataforma web desenvolvida para auxiliar estudantes na organização da rotina escolar. O sistema permite gerenciar matérias, tarefas e anotações, além de acompanhar compromissos por meio de um calendário de estudos.

O objetivo é facilitar o planejamento dos estudos, melhorar a organização das atividades e ajudar os estudantes a acompanhar seu progresso.

### Funcionalidades implementadas

- Cadastro, login e gerenciamento de conta de usuário.
- Painel inicial com resumo das atividades.
- Cadastro, edição, visualização e exclusão de matérias.
- Cadastro e gerenciamento de tarefas.
- Definição de prioridades das tarefas: baixa, média e alta.
- Controle de tarefas pendentes e concluídas.
- Organização de anotações por matéria.
- Calendário de estudos com visualização das tarefas por data.
- Identificação de tarefas próximas do prazo e atrasadas.
- Separação dos dados de cada usuário.

## Integrantes

- João Gabriel Soares Gomes da Silva
- Geirryson Costa Vieira

## Tecnologias utilizadas

- PHP
- Laravel 13
- MySQL
- HTML5
- CSS3
- Tailwind CSS
- JavaScript
- Blade
- Vite
- Composer
- Node.js e NPM
- Git e GitHub

## Pré-requisitos

Antes de executar o projeto, é necessário ter instalado:

- PHP em versão compatível com o Laravel 13.
- Composer.
- MySQL.
- Node.js e NPM.
- Git.

## Como executar o projeto

### 1. Clonar o repositório

```bash
git clone URL_DO_REPOSITORIO
```

Entre na pasta do projeto:

```bash
cd educapro
```

### 2. Instalar as dependências do PHP

```bash
composer install
```

### 3. Instalar as dependências do JavaScript

```bash
npm install
```

### 4. Configurar o ambiente

Crie o arquivo `.env` a partir do modelo:

```bash
cp .env.example .env
```

Abra o arquivo `.env` e configure a conexão com o banco de dados:

```env
APP_NAME=EducaPro
APP_ENV=local
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=educapro
DB_USERNAME=root
DB_PASSWORD=
```

**Observação:** ajuste `DB_USERNAME` e `DB_PASSWORD` conforme as configurações do MySQL instalado na máquina.

### 5. Criar o banco de dados

No MySQL ou phpMyAdmin, execute:

```sql
CREATE DATABASE educapro;
```

### 6. Gerar a chave da aplicação

```bash
php artisan key:generate
```

### 7. Executar as migrations

```bash
php artisan migrate
```

### 8. Compilar os arquivos do projeto

```bash
npm run build
```

### 9. Iniciar o servidor

```bash
php artisan serve
```

### 10. Acessar o sistema

Abra o navegador e acesse:

```text
http://127.0.0.1:8000
```

## Estrutura principal do projeto

```text
educapro/
├── app/
│   ├── Http/Controllers/
│   └── Models/
├── database/
│   └── migrations/
├── resources/
│   └── views/
│       ├── calendar/
│       ├── notes/
│       ├── subjects/
│       ├── tasks/
│       └── layouts/
├── routes/
│   └── web.php
├── public/
├── README.md
└── composer.json
```

## Objetivo final

O EducaPro busca oferecer uma ferramenta simples e organizada para auxiliar estudantes no planejamento de suas atividades escolares, reunindo em um único ambiente o gerenciamento de matérias, tarefas, anotações e calendário de estudos.<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework.

In addition, [Laracasts](https://laracasts.com) contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

You can also watch bite-sized lessons with real-world projects on [Laravel Learn](https://laravel.com/learn), where you will be guided through building a Laravel application from scratch while learning PHP fundamentals.

## Agentic Development

Laravel's predictable structure and conventions make it ideal for AI coding agents like Claude Code, Cursor, and GitHub Copilot. Install [Laravel Boost](https://laravel.com/docs/ai) to supercharge your AI workflow:

```bash
composer require laravel/boost --dev

php artisan boost:install
```

Boost provides your agent 15+ tools and skills that help agents build Laravel applications while following best practices.

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
