# Company Hub - Plugin WordPress

Um sistema CRM + Painel de Comando Digital completo para WordPress, desenvolvido para centralizar a gestão de sites, leads, tarefas, finanças e métricas da sua empresa.

## 🎯 Características Principais

- **Frontend Próprio**: Interface React independente do wp-admin
- **Autenticação Segura**: Sistema de login separado com perfis de acesso
- **Arquitetura Modular**: Módulos podem ser ativados/desativados conforme necessário
- **API REST**: Backend robusto com endpoints seguros
- **Design Responsivo**: Interface moderna e mobile-friendly

## 📊 Módulos Incluídos

### 1. Dashboard Central
- Resumo com cards e gráficos
- Estatísticas em tempo real
- Notificações e alertas
- Atividade recente

### 2. Gestão de Sites
- Cadastro de todos os sites da empresa
- Monitoramento de uptime e SSL
- Controle de domínios e servidores
- Status de cada site

### 3. CRM & Leads
- Sistema completo de gestão de leads
- Acompanhamento de status
- Histórico de interações
- Origem dos contatos

### 4. Gestão de Tarefas
- Sistema Kanban (A Fazer, Em Andamento, Concluído)
- Prioridades e prazos
- Atribuição a usuários
- Organização por projetos

### 5. Financeiro
- Controle de receitas e despesas
- Relatórios de lucro
- Categorização por site/projeto
- Resumos visuais

### 6. Configurações
- Gerenciamento de usuários
- Controle de módulos
- Integrações externas
- Perfis de acesso

## 🚀 Instalação

### 1. Upload do Plugin
1. Faça upload da pasta `company-hub` para `/wp-content/plugins/`
2. Ative o plugin no painel do WordPress
3. **IMPORTANTE**: Após ativar, vá em Configurações > Links Permanentes e clique em "Salvar alterações" para atualizar as regras de URL

### 2. Configuração Inicial
1. O plugin criará automaticamente as tabelas necessárias no banco de dados
2. Um usuário admin padrão será criado automaticamente:
   - **Usuário**: admin
   - **Senha**: admin123
   - **Email**: admin@company.com
3. Acesse o painel administrativo em WP Admin > Company Hub para verificar o status

### 3. Compilar Assets (Desenvolvimento)
```bash
# Instalar dependências
npm install

# Desenvolvimento
npm run dev

# Build para produção
npm run build
```

## 🔐 Acesso ao Sistema

### URL de Acesso
- **Login**: `https://seusite.com/company-hub/login`
- **Dashboard**: `https://seusite.com/company-hub/`
- **Admin WordPress**: `https://seusite.com/wp-admin/admin.php?page=company-hub`

### Solução de Problemas

#### Erro 404 ao acessar /company-hub/
1. Vá em **WP Admin > Configurações > Links Permanentes**
2. Clique em **"Salvar alterações"** (mesmo sem alterar nada)
3. Isso irá recriar as regras de URL do WordPress
4. Teste novamente o acesso

#### Plugin não carrega após ativação
1. Verifique se não há conflitos com outros plugins
2. Ative o modo debug do WordPress (`WP_DEBUG = true`)
3. Verifique os logs de erro do servidor
4. Certifique-se de que o PHP está na versão 7.4 ou superior

### Perfis de Usuário
- **Admin**: Acesso completo a todos os módulos e configurações
- **Colaborador**: Acesso limitado (visualização, leads e tarefas)

## 🏗️ Estrutura do Plugin

```
company-hub/
├── company-hub.php          # Arquivo principal
├── .htaccess               # Regras de segurança
├── includes/                # Classes PHP
│   ├── class-database.php   # Gerenciamento do banco
│   ├── class-auth.php       # Autenticação
│   ├── class-api.php        # API REST
│   ├── class-modules.php    # Sistema de módulos
│   ├── class-frontend.php   # Frontend
│   ├── class-admin.php      # Painel administrativo
│   ├── class-security.php   # Segurança
│   └── class-utils.php      # Utilitários
├── admin/                   # Assets do admin
│   ├── css/                 # Estilos do admin
│   └── js/                  # Scripts do admin
├── assets/                  # Assets do frontend
│   ├── src/                 # Código fonte React
│   └── dist/                # Build compilado
├── languages/               # Arquivos de tradução
├── package.json             # Dependências Node.js
├── vite.config.js          # Configuração Vite
└── README.md               # Documentação
```

## 🔧 Desenvolvimento

### Tecnologias Utilizadas
- **Backend**: PHP (WordPress)
- **Frontend**: React + Vite
- **Banco de Dados**: MySQL (tabelas customizadas)
- **API**: WordPress REST API
- **Autenticação**: Sistema próprio com sessões

### Endpoints da API
- `POST /wp-json/company-hub/v1/auth/login` - Login
- `POST /wp-json/company-hub/v1/auth/logout` - Logout
- `GET /wp-json/company-hub/v1/dashboard/stats` - Estatísticas
- `GET /wp-json/company-hub/v1/sites` - Lista de sites
- `GET /wp-json/company-hub/v1/leads` - Lista de leads
- `GET /wp-json/company-hub/v1/tasks` - Lista de tarefas
- `GET /wp-json/company-hub/v1/financial` - Registros financeiros

### Banco de Dados
O plugin cria as seguintes tabelas:
- `wp_ch_users` - Usuários do sistema
- `wp_ch_sites` - Sites da empresa
- `wp_ch_leads` - Leads e contatos
- `wp_ch_tasks` - Tarefas e projetos
- `wp_ch_financial` - Registros financeiros
- `wp_ch_accounts` - Contas externas
- `wp_ch_backlinks` - Backlinks
- `wp_ch_metrics` - Métricas dos sites

## 🔒 Segurança

- ✅ Autenticação independente do WordPress
- ✅ Sanitização e validação de dados de entrada
- ✅ Verificação de permissões por endpoint
- ✅ Proteção contra SQL injection
- ✅ Criptografia de senhas com password_hash()
- ✅ Rate limiting para tentativas de login
- ✅ Headers de segurança (CSP, XSS Protection, etc.)
- ✅ Proteção CSRF com nonces
- ✅ Logs de atividade e auditoria

## 🎨 Personalização

### Modificar Estilos
Edite o arquivo `assets/src/App.css` e execute `npm run build`

### Adicionar Módulos
1. Registre o módulo em `includes/class-modules.php`
2. Crie o componente React em `assets/src/components/`
3. Adicione as rotas necessárias

### Integrações Externas
Configure APIs externas através do módulo de Configurações:
- Google Analytics
- Google Search Console
- APIs de afiliados
- Webhooks personalizados

## 🔧 Hooks e Filtros Disponíveis

### Actions
- `company_hub_after_login` - Executado após login bem-sucedido
- `company_hub_before_logout` - Executado antes do logout
- `company_hub_user_created` - Executado quando um usuário é criado
- `company_hub_site_checked` - Executado após verificação de uptime

### Filters
- `company_hub_sanitize_input` - Filtro para sanitização customizada
- `company_hub_user_capabilities` - Modificar capacidades do usuário
- `company_hub_api_response` - Filtrar respostas da API
- `company_hub_modules` - Adicionar/remover módulos

## 📋 Requisitos do Sistema

- **WordPress**: 5.0 ou superior
- **PHP**: 7.4 ou superior
- **MySQL**: 5.6 ou superior
- **Extensões PHP**: OpenSSL, cURL, JSON
- **Memória**: Mínimo 128MB (recomendado 256MB)

## 🚀 Performance

- Scripts carregados apenas nas páginas necessárias
- Otimização de consultas ao banco de dados
- Cache de dados quando apropriado
- Limpeza automática de dados antigos
- Compressão de assets em produção

## 📈 Próximas Funcionalidades

- [ ] 🔗 Integração com Google Analytics
- [ ] 🔍 Monitoramento automático de backlinks
- [ ] 🔔 Sistema de webhooks
- [ ] 📄 Relatórios em PDF
- [ ] 📧 Notificações por email
- [ ] 🔌 API para integrações externas
- [ ] 📊 Dashboard widgets personalizáveis
- [ ] 💾 Sistema de backup automático
- [ ] 📱 App mobile (PWA)
- [ ] 🌐 Suporte multi-idioma completo

## 🐛 Suporte

Para suporte técnico:
1. Verifique a documentação acima
2. Consulte os logs de erro do WordPress
3. Entre em contato com a equipe de desenvolvimento

### Logs Importantes
- WordPress Debug Log: `/wp-content/debug.log`
- Logs de atividade: Painel Admin > Company Hub
- Logs do servidor: Consulte seu provedor de hospedagem

## 📄 Licença

Este plugin é proprietário e destinado ao uso interno da empresa. 
Não deve ser distribuído, copiado ou modificado sem autorização expressa.

---

**Company Hub v1.0.0** - Sistema CRM completo para gestão empresarial integrada.

*Desenvolvido com ❤️ para otimizar a gestão digital da sua empresa.*