# Eco Conect

**Uma comunidade para dar visibilidade a projetos de preservação ambiental e conectar pessoas que querem colaborar.**

O Eco Conect é uma aplicação web dedicada à publicação e à descoberta de iniciativas voltadas à preservação do meio ambiente. A proposta é oferecer um espaço onde responsáveis por projetos possam apresentar suas ideias, compartilhar materiais e encontrar pessoas interessadas em contribuir.

O projeto faz parte do meu portfólio de desenvolvimento web e reúne publicação de conteúdo, perfis de usuários e comunicação em uma aplicação construída com Laravel.

## A proposta

Uma iniciativa ambiental precisa alcançar pessoas para ganhar apoio e reunir colaboradores. O Eco Conect foi pensado para facilitar esse encontro: quem desenvolve um projeto pode divulgá-lo em uma comunidade dedicada ao tema, enquanto visitantes podem conhecer iniciativas e entrar em contato com seus responsáveis.

A plataforma busca:

- Ampliar a visibilidade de projetos de preservação ambiental.
- Organizar informações e materiais de cada iniciativa em uma página própria.
- Aproximar responsáveis por projetos e possíveis colaboradores.
- Incentivar a troca de conhecimento e a participação em ações ambientais.

## Funcionalidades

- **Publicação de projetos:** cadastro com título, resumo, descrição e link para o site da iniciativa.
- **Materiais de divulgação:** inclusão de imagens, documentos PDF e links de vídeos.
- **Descoberta de iniciativas:** listagem pública de projetos, busca por título e paginação.
- **Página de cada projeto:** endereço baseado no título, com informações e materiais reunidos.
- **Gestão de projetos:** área de projetos do usuário, com edição e exclusão controladas por permissões.
- **Perfis públicos:** apresentação dos integrantes da comunidade.
- **Mensagens entre usuários:** caixa de entrada e conversas para facilitar o contato.
- **Autenticação e conta:** cadastro, login, recuperação de senha e edição de perfil.

## Como a comunidade funciona

1. O visitante explora os projetos publicados e conhece suas propostas.
2. Quem deseja divulgar uma iniciativa cria uma conta e publica o projeto com seus materiais.
3. Pessoas interessadas consultam os perfis e usam as mensagens para conversar sobre possíveis colaborações.

## Tecnologias

| Camada | Tecnologias |
| --- | --- |
| Backend | PHP e Laravel 12 |
| Interface | Blade, Tailwind CSS e Alpine.js |
| Assets e ferramentas de frontend | Vite, JavaScript e npm |
| Autenticação | Laravel Breeze |
| Persistência | Eloquent ORM e migrations |
| Tratamento de conteúdo HTML | Mews Purifier |
| Testes | Pest PHP |

## Organização do código

A aplicação segue a estrutura MVC do Laravel. Controllers recebem as requisições, models representam os dados e views Blade compõem as páginas. O código também separa validações em Form Requests, regras de autorização em Policies e operações de mídia em um serviço próprio.

```text
app/
├── Http/Controllers/   # Fluxos de projetos, perfis, mensagens e autenticação
├── Http/Requests/      # Validação das entradas
├── Models/            # Entidades e relacionamentos
├── Policies/          # Regras de autorização
└── Services/          # Operações de mídia
 database/migrations/  # Estrutura do banco de dados
 resources/views/      # Páginas e componentes Blade
 routes/               # Rotas da aplicação
 tests/                # Testes automatizados
```

## Executar localmente

Tenha PHP compatível com as dependências do `composer.lock`, Composer, Node.js com npm e PostgreSQL disponíveis. A busca por título utiliza o operador `ILIKE` do PostgreSQL, embora o `.env.example` venha configurado para SQLite.

Na pasta do projeto, instale as dependências:

```sh
composer install
npm install
```

Copie `.env.example` para `.env` e ajuste a configuração do banco para uma instância local. Exemplo:

```dotenv
APP_NAME="Eco Conect"
APP_URL=http://localhost:8000
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=eco_conect
DB_USERNAME=seu_usuario
DB_PASSWORD=sua_senha
```

Crie o banco `eco_conect` no PostgreSQL e habilite a extensão `pdo_pgsql` no PHP. Depois, prepare a aplicação:

```sh
php artisan key:generate
php artisan migrate
php artisan storage:link
```

Inicie o servidor:

```sh
php artisan serve
```

Em outro terminal, inicie o Vite:

```sh
npm run dev
```

Acesse `http://localhost:8000`. Para testar recursos que enviam e-mail, o mailer `log` do `.env.example` registra as mensagens em `storage/logs/laravel.log`; o envio real depende da configuração de um serviço de e-mail.

## Testes

O repositório inclui testes com Pest para fluxos de autenticação e perfil. Para executar a suíte em um ambiente de testes configurado:

```sh
php artisan test
```
