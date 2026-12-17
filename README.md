#  EducaPro

## Sobre o projeto

O **EducaPro** é uma plataforma web desenvolvida para auxiliar estudantes na organização da rotina escolar. O sistema reúne ferramentas para gerenciar matérias, tarefas, anotações e compromissos em um calendário de estudos.

O objetivo é facilitar o planejamento dos estudos, melhorar a organização das atividades e ajudar os estudantes a acompanhar seu progresso.Tornando algo mais prático e 
eficaz!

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

- **PHP 8.3+** — linguagem principal do projeto.
- **Laravel 13** — framework de desenvolvimento.
- **MySQL** — banco de dados.
- **HTML5** — estrutura das páginas.
- **CSS3** — estilização.
- **Tailwind CSS** — biblioteca de estilos.
- **JavaScript** — recursos interativos.
- **Blade** — mecanismo de templates do Laravel.
- **Vite** — compilação dos arquivos front-end.
- **Composer** — gerenciamento das dependências PHP.
- **Node.js e NPM** — gerenciamento das dependências JavaScript.
- **Git e GitHub** — controle de versão e hospedagem do código.

## Pré-requisitos

Antes de executar o projeto, é necessário instalar:

- PHP 8.3 ou superior.
- Composer 2.x.
- MySQL (recomendado MySQL 8.0 ou superior).
- Node.js 20.19+ ou 22.12+.
- NPM.
- Git.

Também é necessário habilitar as extensões PHP exigidas pelo Laravel, incluindo PDO para MySQL, OpenSSL, Mbstring, Tokenizer, XML, Ctype, Fileinfo e BCMath.

## Como executar o projeto

Siga os passos abaixo após clonar o repositório.

### 1. Clonar o repositório

```bash
git clone https://github.com/joaogb2299-oss/Educapro.git
```

Entre na pasta do projeto:

```bash
cd Educapro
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

Crie o arquivo `.env` a partir do modelo disponibilizado:

```bash
cp .env.example .env
```

Abra o arquivo `.env` e configure as informações da aplicação e do banco de dados:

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

**Importante:** ajuste o usuário e a senha do MySQL conforme a configuração da máquina utilizada.

### 5. Criar o banco de dados

No MySQL ou phpMyAdmin, crie o banco de dados:

```sql
CREATE DATABASE educapro;
```

### 6. Gerar a chave da aplicação

```bash
php artisan key:generate
```

### 7. Executar as migrations

Este comando cria as tabelas necessárias no banco de dados:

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

http://127.0.0.1:8000

## Estrutura principal do projeto


```text
Educapro/
├── app/
│   ├── Http/Controllers/
│   └── Models/
├── database/
│   └── migrations/
├── resources/
│   ├── css/
│   ├── js/
│   └── views/
│       ├── calendar/
│       ├── notes/
│       ├── subjects/
│       ├── tasks/
│       └── layouts/
├── routes/
│   └── web.php
├── public/
├── tests/
├── .env.example
├── composer.json
├── package.json
└── README.md
```
## Objetivo final

O EducaPro busca oferecer uma ferramenta simples e organizada para auxiliar estudantes no planejamento de suas atividades escolares, reunindo em um único ambiente o gerenciamento de matérias, tarefas, anotações e calendário de estudos.
