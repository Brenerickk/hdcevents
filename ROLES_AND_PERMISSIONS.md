# 👥 Sistema de Roles e Permissões - Gestor X

## Visão Geral

O sistema agora possui controle granular de acesso baseado em **roles** (papéis):

- **Admin**: Acesso total + Relatórios + Notas Fiscais
- **Employee**: Acesso básico (Início, Produtos, Vendas)

---

## 📋 Roles Disponíveis

### 1️⃣ ADMIN (Administrador)
```
✅ Dashboard Completo
✅ Gerenciar Produtos (CRUD)
✅ Gerenciar Vendas
✅ Acessar Relatórios (Lucro, Fiscal)
✅ Emitir Notas Fiscais
✅ Ver dados de todos os usuários
```

**Credenciais de teste:**
```
Email: admin@gestorx.com
Senha: admin123
```

---

### 2️⃣ EMPLOYEE (Funcionário)
```
✅ Dashboard (Visão Geral)
✅ Gerenciar Produtos (CRUD)
✅ Registrar Vendas
❌ NÃO pode acessar Relatórios
❌ NÃO pode emitir Notas Fiscais
❌ NÃO pode ver dados de outros usuários
```

**Credenciais de teste:**
```
Email: joao@gestorx.com
Senha: employee123

Email: maria@gestorx.com
Senha: employee123

Email: carlos@gestorx.com
Senha: employee123
```

---

## 🔐 Como Implementar Controle de Acesso

### 1. Em Rotas (routes/web.php)

```php
// Apenas Admin pode acessar
Route::middleware('role:admin')->group(function () {
    Route::get('/relatorios', ...)->name('relatorio.index');
    Route::post('/fiscal', ...)->name('fiscal.store');
});

// Multiple roles
Route::middleware('role:admin,employee')->group(function () {
    Route::resource('produtos', ProductController::class);
});
```

---

### 2. Em Views (Blade)

```blade
{{-- Mostrar apenas para Admin --}}
@if(auth()->user() && auth()->user()->role === 'admin')
    <a href="/relatorios" class="nav-link">
        <i class="fas fa-file-invoice-dollar"></i> Relatórios
    </a>
@endif

{{-- Mostrar para Employee também --}}
@if(auth()->user() && auth()->user()->role === 'employee')
    <div class="alert alert-info">
        Você é um funcionário. Contate o administrador para outras funcionalidades.
    </div>
@endif
```

---

### 3. Em Controllers

```php
<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function profitReport()
    {
        // O middleware já verificou, mas podemos fazer dupla verificação:
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Apenas administradores podem gerar relatórios.');
        }

        return view('dashboard.relatorio');
    }
}
```

---

### 4. Usando Helper Functions

```php
<?php

use App\Helpers\RoleHelper;

// Em controllers
if (RoleHelper::isAdmin()) {
    // Fazer algo apenas para admin
}

// Em blade
@if(RoleHelper::isAdmin())
    <!-- Mostrar conteúdo admin -->
@endif
```

---

## 📱 Sidebar Dinâmica

O sidebar agora mostra diferentes opções baseado no role:

```
[Admin]
├── 📊 Início
├── 📦 Produtos
├── 🛒 Vendas
├── 💰 Relatórios        ← Apenas Admin
└── 🚪 Sair

[Employee]
├── 📊 Início
├── 📦 Produtos
├── 🛒 Vendas
└── 🚪 Sair              ← Sem Relatórios
```

---

## 🔄 Mudando Roles de Usuários

### Pelo Terminal (Tinker)

```bash
php artisan tinker

# Mudar um usuário para admin
User::find(1)->update(['role' => 'admin']);

# Mudar para employee
User::find(2)->update(['role' => 'employee']);

# Ver um usuário específico
User::find(1);
```

### Via Migration

```php
// database/migrations/change_user_roles.php

Schema::table('users', function (Blueprint $table) {
    // Alterar role existente
    DB::table('users')->where('id', 1)->update(['role' => 'admin']);
});
```

---

## 🚨 Mensagens de Erro

Quando um usuário tenta acessar uma rota restrita:

```
❌ 403 - Você não tem permissão para acessar esta página.
```

---

## 🔒 Segurança

- ✅ Middleware valida em **todas as requisições**
- ✅ Impossible to bypass frontend checks
- ✅ Backend sempre verifica permissões
- ✅ Roles são armazenados no banco de dados

---

## 📊 Estrutura do Banco

```sql
users
├── id
├── name
├── email
├── password
├── role (enum: 'admin', 'employee')  ← Novo
├── created_at
└── updated_at
```

---

## 🔮 Próximas Implementações

1. Dashboard customizado por role
2. Auditoria de ações (quem deletou o quê?)
3. Permissões granulares (admin pode editar salário?)
4. Controle de horário de trabalho
5. Comissão automática por vendedor

---

**Versão:** 1.0  
**Criado:** 14 de maio de 2026  
**Mantido por:** GitHub Copilot
