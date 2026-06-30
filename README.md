# Sistema de Agendamentos — SENAI/SC

Aplicação web completa de gerenciamento de agendamentos entre atendentes e clientes, desenvolvida como teste técnico para FIESC/SENAI SC.

---

## Sumário

- [Pré-requisitos](#pré-requisitos)
- [Instalação](#instalação)
- [Credenciais de acesso](#credenciais-de-acesso)
- [Módulos](#módulos)
- [Stack e padrões](#stack-e-padrões)
- [Estrutura de pastas](#estrutura-de-pastas)
- [Referência da API](#referência-da-api)

---

## Pré-requisitos

| Ferramenta | Versão mínima |
|---|---|
| PHP | 8.2 |
| Composer | 2.x |
| Node.js | 18+ |
| npm | 9+ |
| MySQL | 8.0 |

---

## Instalação

### 1. Clone o repositório

```bash
git clone <url-do-repositorio> sistema_de_agendamentos
cd sistema_de_agendamentos
```

### 2. Instale as dependências PHP

```bash
composer install
```

### 3. Configure o ambiente

```bash
cp .env.example .env
```

Edite o arquivo `.env` e configure as variáveis do banco de dados:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=sistema_agendamentos
DB_USERNAME=seu_usuario
DB_PASSWORD=sua_senha

FRONTEND_URL=http://localhost:5173
```

### 4. Gere a chave da aplicação

```bash
php artisan key:generate
```

### 5. Crie o banco de dados

```sql
CREATE DATABASE sistema_agendamentos CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### 6. Execute as migrations e seeders

```bash
php artisan migrate --seed
```

Isso criará todas as tabelas e populará o banco com:
- 1 usuário administrador
- 2 atendentes com disponibilidades cadastradas
- 10 agendamentos de exemplo (5 por atendente)

### 7. Instale as dependências JavaScript

```bash
npm install
```

### 8. Inicie os servidores

Abra dois terminais e execute em cada um:

```bash
# Terminal 1 — servidor Laravel
php artisan serve
```

```bash
# Terminal 2 — Vite (HMR para desenvolvimento)
npm run dev
```

Acesse a aplicação em: **http://localhost:8000**

> **Produção:** substitua `npm run dev` por `npm run build` e sirva com Nginx/Apache apontando para a pasta `public/`.

---

## Credenciais de acesso

| Perfil | E-mail | Senha |
|---|---|---|
| Administrador | admin@sistema.com | password123 |
| Atendente | maria@sistema.com | password123 |
| Atendente | joao@sistema.com | password123 |

---

## Módulos

### Autenticação

- Login com e-mail e senha via Laravel Sanctum (token Bearer)
- Token armazenado no `localStorage` e injetado em todas as requisições via Axios
- Logout revoga o token no servidor
- Interceptors globais: `401` redireciona para login; `403` exibe notificação; `500` exibe mensagem genérica

### Usuários

Gerenciamento de usuários com dois perfis: **Administrador** e **Atendente**.

| Operação | Admin | Atendente |
|---|---|---|
| Listar usuários | ✅ | ✅ |
| Criar usuário | ✅ | ❌ |
| Editar qualquer usuário | ✅ | ❌ |
| Editar o próprio perfil | ✅ | ✅ |
| Excluir usuário | ✅ (exceto a si mesmo) | ❌ |

### Disponibilidades

Define os horários em que cada atendente está disponível para atender, por dia da semana.

- Exclusivo para administradores
- Campos: atendente, dia da semana (Dom–Sáb), hora inicial, hora final, ativo/inativo
- Validação: hora final deve ser posterior à hora inicial
- Validação: o usuário selecionado deve ter perfil de atendente

### Agendamentos

Criação e gestão de agendamentos entre clientes e atendentes.

| Operação | Admin | Atendente |
|---|---|---|
| Listar todos os agendamentos | ✅ | ❌ |
| Listar próprios agendamentos | ✅ | ✅ |
| Criar agendamento | ✅ | ✅ |
| Cancelar agendamento | ✅ | ✅ |

**Fluxo de criação:**
1. Selecionar atendente e data
2. O sistema consulta automaticamente os horários disponíveis (slots de 1 hora livres de agendamentos existentes)
3. Selecionar um horário disponível
4. Informar nome e e-mail do cliente
5. Confirmar — o sistema valida novamente a disponibilidade do slot antes de persistir

---

## Stack e padrões

**Backend**
- Laravel 11 (PHP 8.3)
- Laravel Sanctum — autenticação por token (Bearer)
- MySQL 8 — banco de dados relacional
- MVC + Service Layer + Repository Pattern
- Interfaces para todos os Repositories (injetadas via `AppServiceProvider`)
- FormRequests para validação de entrada
- Enums PHP para roles (`admin`/`attendant`) e dias da semana (`0`–`6`)
- Helper `ApiResponse` com respostas padronizadas e códigos HTTP corretos

**Frontend**
- Vue.js 3 com Composition API e `<script setup>`
- Vue Router 4 — roteamento client-side com guards de autenticação e autorização
- Pinia — gerenciamento de estado (token + dados do usuário)
- Axios — cliente HTTP com interceptors
- Vite — bundler e servidor de desenvolvimento
- Tailwind CSS 3 — estilização

---

## Estrutura de pastas

```
app/
├── Enums/
│   ├── DayOfWeek.php          # Enum int-backed (0=Dom … 6=Sáb)
│   └── UserRole.php           # Enum string-backed (admin / attendant)
├── Http/
│   ├── Controllers/Api/       # AuthController, UserController, AvailabilityController, AppointmentController
│   ├── Helpers/ApiResponse.php
│   ├── Middleware/CheckRole.php
│   └── Requests/              # StoreUserRequest, UpdateUserRequest, StoreAvailabilityRequest, StoreAppointmentRequest
├── Models/                    # User, Availability, Appointment
├── Providers/AppServiceProvider.php
├── Repositories/
│   ├── Contracts/             # Interfaces: UserRepositoryInterface, AvailabilityRepositoryInterface, AppointmentRepositoryInterface
│   ├── UserRepository.php
│   ├── AvailabilityRepository.php
│   └── AppointmentRepository.php
└── Services/                  # UserService, AvailabilityService, AppointmentService

resources/js/
├── App.vue
├── app.js
├── Components/
│   ├── AppLayout.vue          # Navbar + slot de conteúdo + FlashMessage
│   ├── ConfirmModal.vue       # Modal de confirmação (Teleport)
│   └── FlashMessage.vue       # Notificações toast (Teleport, auto-dismiss 4s)
├── composables/
│   ├── useApi.js              # Wrapper Axios com interceptors e tratamento de erro
│   ├── useAuth.js             # login() / logout() + estado do store
│   └── useNotification.js     # Fila reativa de notificações (singleton)
├── Pages/
│   ├── Login.vue
│   ├── Appointments/          # Index.vue, Create.vue
│   ├── Availabilities/        # Index.vue, Form.vue (criar e editar)
│   └── Users/                 # Index.vue, Create.vue, Edit.vue
├── router/index.js            # Rotas + guards (requiresAuth, adminOnly, atendente self-edit)
└── store/auth.js              # Pinia store (token + user, persistido no localStorage)
```

---

## Referência da API

Todas as rotas retornam JSON no envelope:

```json
{
  "success": true,
  "message": "OK",
  "data": { }
}
```

Erros de validação retornam `422` com:

```json
{
  "success": false,
  "message": "Os dados informados são inválidos.",
  "errors": {
    "campo": ["Mensagem de erro."]
  }
}
```

### Autenticação

| Método | Rota | Auth | Descrição |
|---|---|---|---|
| POST | `/api/login` | — | Retorna token Bearer |
| POST | `/api/logout` | ✅ | Revoga o token atual |

### Usuários

| Método | Rota | Auth | Papel |
|---|---|---|---|
| GET | `/api/users` | ✅ | Qualquer |
| POST | `/api/users` | ✅ | Admin |
| GET | `/api/users/{id}` | ✅ | Qualquer |
| PUT | `/api/users/{id}` | ✅ | Admin / próprio |
| DELETE | `/api/users/{id}` | ✅ | Admin |

### Disponibilidades

| Método | Rota | Auth | Papel |
|---|---|---|---|
| GET | `/api/availabilities` | ✅ | Qualquer |
| POST | `/api/availabilities` | ✅ | Admin |
| PUT | `/api/availabilities/{id}` | ✅ | Admin |
| DELETE | `/api/availabilities/{id}` | ✅ | Admin |
| GET | `/api/availabilities/slots?attendant_id=X&date=YYYY-MM-DD` | — | Público |

### Agendamentos

| Método | Rota | Auth | Papel |
|---|---|---|---|
| GET | `/api/appointments` | ✅ | Qualquer (filtrado por perfil) |
| POST | `/api/appointments` | ✅ | Qualquer |
| DELETE | `/api/appointments/{id}` | ✅ | Qualquer (cancela) |
