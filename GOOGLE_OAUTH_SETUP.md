# 🚀 GUIA: Configurar Autenticação com Google

## ✅ O que foi feito:
- ✅ Dashboard do PDV está rodando em `http://localhost:8000`
- ✅ Laravel Socialite instalado
- ✅ Controller de OAuth Google criado
- ✅ Rotas configuradas
- ✅ Banco de dados preparado

---

## 🔧 PRÓXIMO PASSO: Configurar Google OAuth

### 1️⃣ Criar um Projeto no Google Cloud Console

1. Acesse: **https://console.cloud.google.com**
2. Clique em **"Criar projeto"**
3. Nome: `Gestor X PDV`
4. Clique em **"Criar"**

### 2️⃣ Habilitar Google+ API

1. Na barra de busca, procure por: **"Google+ API"**
2. Clique na API e depois em **"Ativar"**
3. Aguarde até 1 minuto para ativar

### 3️⃣ Criar Credenciais OAuth 2.0

1. Vá para **"Credenciais"** (menu lateral esquerdo)
2. Clique em **"Criar credenciais"** → **"ID do cliente OAuth"**
3. Você verá um aviso: clique em **"Configurar consentimento OAuth"**

### 4️⃣ Configurar Tela de Consentimento

1. Escolha: **"Externo"** (tipo de usuário)
2. Clique em **"Criar"**
3. Preencha:
   - **Nome do app**: Gestor X
   - **Email de contato**: seu-email@exemplo.com
   - **Email de contato do desenvolvedor**: seu-email@exemplo.com
4. Clique em **"Salvar e continuar"**
5. Nos demais passos, clique em **"Salvar e continuar"** até finalizar

### 5️⃣ Criar ID do Cliente OAuth

1. Volte para **"Credenciais"**
2. Clique em **"Criar credenciais"** → **"ID do cliente OAuth"**
3. Escolha tipo: **"Aplicação Web"**
4. Preencha:
   - **Nome**: Gestor X Web
   - **URIs autorizados de JavaScript**: `http://localhost:8000`
   - **URIs de redirecionamento autorizados**: 
     ```
     http://localhost:8000/auth/google/callback
     ```
5. Clique em **"Criar"**

### 6️⃣ Copiar as Credenciais

Você receberá um modal com:
- **Client ID**
- **Client Secret**

**Copie ambos!**

### 7️⃣ Adicionar ao `.env` do Laravel

Edite o arquivo `.env` no projeto (c:\Apps\Projetos\appppps\hdcevents\.env):

```env
GOOGLE_CLIENT_ID=SEU_CLIENT_ID_AQUI
GOOGLE_CLIENT_SECRET=SEU_CLIENT_SECRET_AQUI
GOOGLE_REDIRECT_URI=http://localhost:8000/auth/google/callback
```

Substitua `SEU_CLIENT_ID_AQUI` e `SEU_CLIENT_SECRET_AQUI` pelos valores copiados.

### 8️⃣ Testar o Login

1. Abra: **http://localhost:8000**
2. Clique em **"Acessar Painel"** ou **"Login"**
3. Clique em **"Entrar com Google"**
4. Faça login com sua conta Google
5. Você será redirecionado para o Dashboard! 🎉

---

## 📱 Acessar o Dashboard

- **URL Local**: http://localhost:8000
- **Home**: http://localhost:8000
- **Login**: http://localhost:8000/login
- **Dashboard**: http://localhost:8000/dashboard (após login)

---

## 🎨 Páginas Disponíveis

Após fazer login:
- 📊 **Dashboard** - Visão Geral de Vendas
- 📦 **Produtos** - Gestão de Inventário
- 💰 **Vendas** - Histórico e Gráficos de Vendas
- 📈 **Relatórios** - Análise Financeira
- 🧾 **Fiscal** - Emissão de NF-e

---

## ⚙️ Troubleshooting

### "Erro ao conectar com Google"
- Verifique se `GOOGLE_CLIENT_ID` e `GOOGLE_CLIENT_SECRET` estão corretos no `.env`
- Reinicie o servidor Laravel após editar `.env`

### "Redirect URI não registrada"
- Certifique-se de que adicionou `http://localhost:8000/auth/google/callback` nas credenciais do Google

### "Porta 8000 já está em uso"
```powershell
# Use uma porta diferente
php artisan serve --port=8001
```

---

## 📝 Notas Importantes

1. A aplicação está em **modo desenvolvimento** (`APP_DEBUG=true`)
2. O banco de dados está em **SQLite/MySQL** local
3. A senha do usuário é **opcional** ao usar Google OAuth
4. O email do Google é único e é usado como identificador

---

**Pronto!** Seu PDV está online com autenticação Google! 🚀
