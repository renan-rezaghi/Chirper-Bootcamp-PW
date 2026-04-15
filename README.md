# Chirper - Laravel Bootcamp

Uma aplicação moderna de microblogging construída com Laravel, Vue 3, Inertia.js e Tailwind CSS.

## Funcionalidades

### Core do Bootcamp
- ✅ **Autenticação de Usuários** - Login, Registro e Logout
- ✅ **CRUD de Chirps** - Criar, ler, atualizar e deletar chirps (posts curtos)
- ✅ **Autorização** - Apenas o autor pode editar/deletar seu chirp
- ✅ **Paginação** - Listagem com 10 chirps por página
- ✅ **Timestamps** - Exibição de quando foi criado e editado

### Feature Extra - Sistema de Likes
- ✅ **Likes/Curtidas** - Usuários podem curtir/descurtir chirps
- ✅ **Contagem de Likes** - Mostra o total de curtidas em cada chirp
- ✅ **Indicador Visual** - Ícone de coração muda de cor quando curtido

## Tecnologias Utilizadas

- **Backend**: Laravel 12
- **Frontend**: Vue 3 + TypeScript
- **Framework Frontend**: Inertia.js v2
- **Database**: SQLite
- **Styling**: Tailwind CSS
- **Build Tool**: Vite
- **Autenticação**: Laravel Breeze

## Instalação

### Pré-requisitos
- PHP 8.2+
- Node.js 18+
- npm ou yarn

### Setup

1. **Clone o repositório**
```bash
git clone <seu-repositorio>
cd Bootcamp-Chirper
```

2. **Instale as dependências PHP**
```bash
composer install
```

3. **Instale as dependências JavaScript**
```bash
npm install
```

4. **Configure o arquivo .env**
```bash
php artisan key:generate
```

5. **Execute as migrações**
```bash
php artisan migrate
```

6. **Popule o banco com dados de teste (opcional)**
```bash
php artisan db:seed
```

## Rodando a Aplicação

### Desenvolvimento

**Terminal 1 - Servidor Laravel:**
```bash
php artisan serve
```

**Terminal 2 - Dev Server Vite:**
```bash
npm run dev
```

A aplicação estará disponível em `http://localhost:8000`

### Produção

```bash
npm run build
php artisan serve
```

## Estrutura do Projeto

```
app/
  ├── Models/
  │   ├── User.php
  │   ├── Chirp.php      (novo)
  │   └── Like.php       (feature extra)
  ├── Controllers/
  │   ├── ChirpController.php    (CRUD)
  │   └── LikeController.php     (feature extra)
  └── Policies/
      └── ChirpPolicy.php        (autorização)

database/
  └── migrations/
      ├── create_users_table.php
      ├── create_chirps_table.php    (novo)
      └── create_likes_table.php     (feature extra)

resources/js/pages/Chirps/
  ├── Index.vue   (listar chirps)
  ├── Create.vue  (criar chirp)
  └── Edit.vue    (editar chirp)

resources/js/components/
  └── ChirpItem.vue  (componente de exibição com likes)
```

## Usuário Teste

- **Email**: test@example.com
- **Senha**: password

(Crie novos usuários normalmente através do registro)

## Rotas Disponíveis

| Método | Rota | Descrição |
|--------|------|-----------|
| GET | `/chirps` | Lista todos os chirps |
| GET | `/chirps/create` | Formulário de criar chirp |
| POST | `/chirps` | Salva um novo chirp |
| GET | `/chirps/{id}/edit` | Formulário de editar |
| PUT | `/chirps/{id}` | Atualiza um chirp |
| DELETE | `/chirps/{id}` | Deleta um chirp |
| POST | `/chirps/{id}/like` | Adiciona um like |
| DELETE | `/chirps/{id}/like` | Remove um like |

## Testes

Execute os testes com:
```bash
php artisan test
```

## Diferenciais

1. **Feature de Likes** - Implementação de um sistema de curtidas que vai além do bootcamp padrão
2. **Interface Moderna** - Design limpo com Tailwind CSS
3. **Validação Completa** - Front-end e back-end
4. **Autorização Proper** - Uso de Policies do Laravel
5. **Code bem organizado** - Segue padrões Laravel

## Requisitos de Entrega

- ✅ Rotas configuradas
- ✅ Banco de dados com migrations
- ✅ Telas rodando (Chirps funcional)
- ✅ Feature principal completa
- ✅ Feature extra (Likes)
- ✅ Hospedado em plataforma (veja instrções de deploy)

## Deploy

O projeto está pronto para ser deployado em plataformas como:
- Vercel
- Heroku
- Railway
- AWS
- DigitalOcean

Veja a seção "Deploy para Produção" para mais detalhes.

## Autor

Desenvolvido para o Bootcamp Laravel 2026

## Licença

MIT
