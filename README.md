# 🐦 Chirper - Microblogs Made Simple

Um projeto de bootcamp minimalista onde você aprende a construir uma rede social de mensagens curtas com **Laravel 12** e **Bootstrap 5**. Post seus pensamentos, curta os de outros, tudo isso em uma interface limpa e responsiva. Sem Javascript complexo, sem Vite, sem frameworks frontend pesados – apenas HTML, CSS e Blade puro! 

> **Ideal para aprender os conceitos fundamentais de Laravel**: rotas, controllers, models, policies, e muito mais.

---

## 🎯 O que é Chirper?

Chirper é um pequeno Twitter. Você pode:
- 📝 **Postar mensagens curtas** (chirps) 
- ✏️ **Editar e deletar** seus próprios chirps
- ❤️ **Curtir chirps** de outros usuários
- 🔍 **Buscar por mensagens** específicas
- 👤 **Gerenciar seu perfil** (nome, email, senha)

Tudo funciona sem recarregar a página (bem, com formulários simples! 😄).

---

## ✨ O que você vai aprender

✅ **Autenticação** - Login e registro com Laravel Breeze  
✅ **Banco de dados** - Migrations, models e relacionamentos  
✅ **Controllers e Rotas** - REST APIs de verdade  
✅ **Policies** - Autorização: quem pode editar/deletar  
✅ **Views em Blade** - Templates simples e poderosos  
✅ **Validação** - Frontend e backend  
✅ **Git e Deploy** - Commitar e colocar no ar  

---

## 🛠️ Stack Tecnológico

| Camada | Tecnologia |
|--------|-----------|
| **Backend** | Laravel 12, PHP 8.2+ |
| **Banco de Dados** | SQLite (dev) / MySQL (prod) |
| **Frontend** | Blade (HTML), Bootstrap 5 |
| **Autenticação** | Laravel Breeze |
| **Deploy** | Qualquer servidor com PHP + Composer |

**Por que Bootstrap em vez de Vite/Vue?**  
Bootcamp é sobre aprender o core do Laravel. Bootstrap deixa tudo focado no backend, sem distrações com build tools. Quando você é craque em Laravel, aí sim você adiciona Vue/React.

---

## 🚀 Como Rodar Localmente

### Pré-requisitos
- PHP 8.2+ (já vem com XAMPP)
- Composer
- Git

### Setup (5 minutos)

```bash
# 1. Clone o repositório
git clone https://seu-repositorio-aqui
cd Bootcamp-Chirper

# 2. Instale dependências
composer install

# 3. Configure o banco e a app
cp .env.example .env
php artisan key:generate

# 4. Rode as migrations
php artisan migrate

# 5. Limpe os caches
php artisan view:clear
php artisan config:clear
```

### Rodar

```bash
php artisan serve
```

Acesse `http://127.0.0.1:8000` no navegador.

---

## 📁 Estrutura do Projeto

```
chirper/
├── app/
│   ├── Models/
│   │   ├── User.php           # Usuário do sistema
│   │   ├── Chirp.php          # Um "chirp" (post curto)
│   │   └── Like.php           # Curtida em um chirp
│   ├── Controllers/
│   │   ├── ChirpController.php    # CRUD dos chirps
│   │   ├── LikeController.php     # Sistema de curtidas
│   │   └── ProfileController.php  # Editar perfil
│   ├── Policies/
│   │   └── ChirpPolicy.php    # Quem pode editar/deletar
│   └── Http/
│       ├── Controllers/Auth/  # Login, registr o
│       └── Middleware/        # Autenticação
│
├── resources/
│   └── views/
│       ├── layouts/app.blade.php     # Layout principal
│       ├── login.blade.php           # Página de login
│       ├── cadastro.blade.php        # Registrar
│       ├── perfil.blade.php          # Seu perfil
│       ├── sobre.blade.php           # Sobre o projeto
│       └── chirps/
│           ├── index.blade.php       # Lista (com busca!)
│           ├── create.blade.php      # Novo chirp
│           └── edit.blade.php        # Editar chirp
│
├── routes/
│   ├── web.php                # Rotas principais
│   ├── auth.php               # Autenticação
│   └── settings.php           # Configurações
│
├── database/
│   └── migrations/            # Criação das tabelas
│
└── public/                    # CSS, JS, imagens públicas
```

---

## 📖 Rotas Principais

| Método | URL | Descrição |
|--------|-----|-----------|
| GET | `/` | Redireciona para login |
| POST | `/login` | Login |
| POST | `/register` | Criar conta |
| GET | `/dashboard` | Dashboard (lista chirps) |
| GET | `/chirps?search=...` | Buscar chirps 🔍 |
| POST | `/chirps` | Criar novo chirp |
| GET | `/chirps/{id}/edit` | Editar chirp |
| PATCH | `/chirps/{id}` | Atualizar chirp |
| DELETE | `/chirps/{id}` | Deletar chirp |
| POST | `/chirps/{id}/like` | Curtir chirp ❤️ |
| DELETE | `/chirps/{id}/like` | Descurtir |
| GET | `/perfil` | Seu perfil |
| PATCH | `/perfil` | Atualizar perfil |

---

## 👤 Contas de Teste

## Crie uma nova conta durante o desenvolvimento!

Ou use essas credenciais se tiverem sido seedadas:

```
Email: test@example.com
Senha: password
```

---

## 💡 Features Principais

### 1️⃣ **CRUD de Chirps**
- Crie, leia, edite e delete seus chirps
- Apenas você consegue editar/deletar os seus
- A view mostra botões só se for seu chirp

### 2️⃣ **Sistema de Likes** ❤️
- Curta chirps de qualquer pessoa
- Descurta clicando de novo
- Mostra o total de curtidas em cada post

### 3️⃣ **Busca Avançada** 🔍
- Procure por palavras nos chirps
- Busca em tempo real
- Botão "Clear" para limpar a busca

### 4️⃣ **Gerenciamento de Perfil**
- Edite seu nome e email
- Mude sua senha
- Acesso rápido via navbar

### 5️⃣ **Autorização com Policies**
- Laravel Gate/Policy
- Apenas dono consegue editar/deletar
- Mensagens de erro apropriadas

---

## 🎓 O que você vai aprender fazendo este projeto

1. **Migrations & Models** - Criar tabelas e relacionamentos
2. **Controllers** - Lógica de negócio
3. **Rotas RESTful** - Padrões HTTP
4. **Blade Templates** - Views server-side
5. **Autenticação** - Usuários e sessões
6. **Authorization (Policies)** - Controle de acesso
7. **Formulários** - Validação e CSRF
8. **Banco de dados** - Queries com Eloquent
9. **Git e GitHub** - Versionamento
10. **Deploy** - Colocar em produção

---

## 🚀 Deploy

O projeto está pronto para rodar em qualquer servidor com PHP e Composer:

### Heroku
```bash
git push heroku main
```

### VPS / Servidor Próprio
```bash
ssh user@seu-servidor
cd /var/www/chirper
git pull origin main
composer install
php artisan migrate
php artisan cache:clear
```

### cPanel / Hosting Compartilhado
1. Upload dos files via FTP
2. `composer install` via terminal SSH
3. Configure `public_html` para apontar a `public/`
4. Crie `.env` com as credenciais do banco

---

## 📝 Comandos Úteis

```bash
# Migrations
php artisan migrate
php artisan migrate:rollback
php artisan migrate:fresh --seed

# Cache
php artisan cache:clear
php artisan view:clear
php artisan config:clear

# Testes
php artisan test

# Git
git add .
git commit -m "Mensagem aqui"
git push origin main
```

---

## 🐛 Troubleshooting

**"Class not found"?**
```bash
composer dump-autoload
```

**Views não atualizam?**
```bash
php artisan view:clear
```

**Erro de permissão de arquivo?**
```bash
chmod -R 775 storage bootstrap/cache
```

---

## 👨‍💻 Desenvolvedor

Criado como projeto do **Bootcamp Laravel 2026**.

Se tiver dúvidas, veja a documentação oficial:
- [Laravel Docs](https://laravel.com/docs)
- [Blade Templating](https://laravel.com/docs/blade)
- [Authorization](https://laravel.com/docs/authorization)

---

## 📄 Licença

MIT - Use à vontade para aprender e ensinar!

---

**Bora construir algo incrível?** 🚀✨
