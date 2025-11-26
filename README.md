📋 **Sobre o Projeto**

SAEP Saúde é um sistema web desenvolvido para entusiastas de atividades físicas compartilharem suas rotinas de exercício, interagirem com a comunidade através de curtidas e comentários, e acompanharem suas estatísticas pessoais.

Desenvolvido com tecnologias web fundamentais (PHP, HTML, CSS, JavaScript) e MySQL, o projeto oferece uma experiência de usuário fluida, responsiva e segura.

🎯 **Objetivo**

Criar uma plataforma social dedicada a atividades físicas onde usuários possam:

• Registrar suas atividades (corrida, caminhada, trilha)

• Compartilhar com a comunidade

• Interagir através de curtidas e comentários

• Acompanhar estatísticas pessoais



✨ Funcionalidades

🔐 Autenticação & Segurança

•
✅ Sistema de login/logout com sessão PHP

•
✅ Proteção contra SQL Injection (Prepared Statements)

•
✅ Proteção contra XSS (Escape de HTML)

•
✅ Validação de entrada no servidor

•✅ Rotas protegidas (apenas usuários autenticados)

🏃 Gerenciamento de Atividades

•✅ Criar novas atividades (Corrida, Caminhada, Trilha)

•✅ Listar atividades com paginação (4 por página)

•✅ Filtrar por tipo de atividade

•✅ Exibir detalhes completos (distância, duração, calorias, data)

•✅ Conversão automática de unidades (metros → km, minutos → horas)

👥 Interações Sociais

•✅ Sistema de curtidas (likes) com contagem em tempo real

•✅ Sistema de comentários com visualização de autor e data

•✅ Atualização dinâmica sem recarregar página

👤 Perfil do Usuário

•✅ Foto de perfil personalizada

•✅ Exibição de estatísticas (total de atividades, calorias queimadas)

•✅ Links para redes sociais

•✅ Informações públicas do perfil

📱 Interface & UX

•✅ Design responsivo (Desktop, Tablet, Mobile)

•✅ Modal de login intuitivo

•✅ Formulário de criação de atividade com validação

•✅ Notificações de sucesso/erro em tempo real

•✅ Paginação com navegação clara




🛠️ Stack Tecnológico

**Backend**

• PHP 7.4+ - Linguagem de servidor

• MySQL 5.7+ - Banco de dados relacional

• Prepared Statements - Proteção contra SQL Injection

**Frontend**

• HTML5 - Estrutura semântica

• CSS3 - Estilos responsivos e modernos

• JavaScript (Vanilla) - Lógica da aplicação
 Arquitetura

• SPA (Single Page Application) - Experiência fluida sem recarregar

• RESTful APIs - Comunicação cliente-servidor

• MVC Pattern - Separação de responsabilidades




📊 Banco de Dados

Diagrama de Entidades

Plain Text


┌─────────────┐
│  usuarios   │
├─────────────┤
│ id (PK)     │
│ nome        │
│ nome_usuario│
│ email       │
│ senha       │
│ imagem      │
│ total_*     │
└────┬────────┘
     │
     ├──────────────┬─────────────────┐
     │              │                 │
┌────▼────────┐ ┌──▼──────────┐ ┌───▼──────────┐
│ atividades  │ │   likes     │ │ comentarios  │
├─────────────┤ ├─────────────┤ ├──────────────┤
│ id (PK)     │ │ id (PK)     │ │ id (PK)      │
│ usuario_id  │ │ usuario_id  │ │ usuario_id   │
│ tipo        │ │ atividade_id│ │ atividade_id │
│ distancia   │ │             │ │ conteudo     │
│ duracao     │ │             │ │ createdAt    │
│ calorias    │ │             │ │              │
│ createdAt   │ │             │ │              │
└─────────────┘ └─────────────┘ └──────────────┘


Tabelas

Tabela
Descrição
Registros
usuarios
Dados dos usuários
4
atividades
Atividades registradas
12
likes
Curtidas nas atividades
6+
comentarios
Comentários nas atividades
4+





🚀 Instalação & Setup

Pré-requisitos

• PHP 7.4 ou superior

• MySQL 5.7 ou superior

• Navegador moderno (Chrome, Firefox, Safari, Edge)

• Git (opcional)

Passo 1: Clonar o Repositório

Bash


git clone https://github.com/seu-usuario/saepsaude.git
cd saepsaude


Passo 2: Criar o Banco de Dados

Bash


# Sem senha no MySQL
mysql -u root < db/saepsaude.sql

# Com senha no MySQL
mysql -u root -p < db/saepsaude.sql


Passo 3: Configurar Conexão (Opcional )

Se suas credenciais MySQL forem diferentes, edite config/database.php:

PHP


$host = 'localhost';
$user = 'root';
$password = 'sua_senha';
$database = 'saepsaude_db';


Passo 4: Iniciar o Servidor PHP

Bash


php -S localhost:8000 -t public/


Passo 5: Acessar a Aplicação

Abra seu navegador e acesse:

Plain Text


http://localhost:8000





📝 Dados de Teste

Use as credenciais abaixo para testar a aplicação:

Usuário
Senha
Atividades
usuario01
senha123
3
usuario02
senha123
3
usuario03
senha123
3





📁 Estrutura do Projeto

Plain Text


saepsaude/
│
├── 📂 config/
│   └── database.php              # Configuração de conexão MySQL
│
├── 📂 db/
│   └── saepsaude.sql             # Script SQL (tabelas + dados iniciais )
│
├── 📂 src/
│   ├── auth.php                  # Funções de autenticação
│   └── db_functions.php          # Funções auxiliares do banco de dados
│
├── 📂 public/
│   ├── index.html                # Página principal (SPA)
│   ├── style.css                 # Estilos da aplicação
│   ├── script.js                 # Lógica JavaScript
│   │
│   └── 📂 api/
│       ├── check_login.php       # Verificar status de login
│       ├── login.php             # API de autenticação
│       ├── logout.php            # API de logout
│       ├── get_activities.php    # Obter atividades (com paginação)
│       ├── create_activity.php   # Criar nova atividade
│       ├── toggle_like.php       # Curtir/descurtir atividade
│       ├── get_comments.php      # Obter comentários
│       └── add_comment.php       # Adicionar comentário
│
├── 📂 assets/
│   ├── SAEPSaude.png             # Logo da empresa
│   ├── usuario*.jpg              # Fotos de perfil
│   └── *.svg                     # Ícones (coração, comentário, envio, redes sociais)
│
├── README.md                     # Documentação principal
├── README_GITHUB.md              # Este arquivo
└── ARQUIVOS_CRIADOS.txt          # Resumo de arquivos criados





🔌 API Endpoints

Autenticação

Plain Text


POST /api/login.php
GET  /api/check_login.php
POST /api/logout.php


Atividades

Plain Text


GET  /api/get_activities.php?page=1&filter=corrida
POST /api/create_activity.php


Interações

Plain Text


POST /api/toggle_like.php
GET  /api/get_comments.php?activity_id=1
POST /api/add_comment.php





🎨 Design & UX

Paleta de Cores

Cor
Código
Uso
Primária
#333333
Texto, sidebar
Secundária
#483DAD
Botões, destaques
Destaque
#FF0000
Ícones, alertas
Fundo
#FFFFFF
Background principal


Tipografia

• Font Family: Inter (Google Fonts)

• Tamanhos: 12px (pequeno) até 18px (títulos)

• Peso: 400 (regular), 500 (médio), 600 (semi-bold), 700 (bold)

Responsividade

• Desktop: Layout com sidebar fixo (300px)

• Tablet: Layout adaptado com sidebar retrátil

• Mobile: Layout em coluna única (< 768px)



🔒 Segurança

Implementações de Segurança

•✅ Prepared Statements - Proteção contra SQL Injection

•✅ Validação de Entrada - Validação no servidor (não apenas no cliente)

•✅ Escape de HTML - Proteção contra XSS (Cross-Site Scripting)

•✅ Sessões PHP Seguras - Gerenciamento seguro de sessão

•✅ Proteção de Rotas - Verificação de autenticação antes de ações

Boas Práticas

• Senhas armazenadas em texto plano (apenas para demonstração - usar password_hash() em produção)

• Validação em dois níveis (cliente e servidor)

• Índices de banco de dados para otimização




📈 Performance

Otimizações Implementadas

• ✅ Índices em colunas frequentemente consultadas

• ✅ Paginação para limitar dados retornados

• ✅ Lazy loading de comentários

• ✅ Minificação de CSS/JS (recomendado em produção)

• ✅ Cache de assets estáticos

Índices do Banco de Dados

SQL


CREATE INDEX idx_usuario_atividade ON atividades(usuario_id);
CREATE INDEX idx_atividade_like ON likes(atividade_id);
CREATE INDEX idx_usuario_like ON likes(usuario_id);
CREATE INDEX idx_atividade_comentario ON comentarios(atividade_id);
CREATE INDEX idx_usuario_comentario ON comentarios(usuario_id);
CREATE INDEX idx_tipo_atividade ON atividades(tipo_atividade);



🐛 Troubleshooting

Erro: "Erro de conexão"

Solução:

• Verifique se MySQL está rodando: mysql -u root -p

• Confirme as credenciais em config/database.php

• Verifique se o banco de dados foi criado: SHOW DATABASES;

Erro: "Arquivo não encontrado"

Solução:

• Certifique-se de que está servindo a pasta public/: php -S localhost:8000 -t public/

• Verifique os caminhos relativos dos assets em index.html

Login não funciona

Solução:

• Verifique se as sessões PHP estão habilitadas

• Confirme que os dados de teste existem no banco: SELECT * FROM usuarios;

• Verifique o console do navegador (F12) para erros

Atividades não aparecem

Solução:

• Verifique se o banco de dados foi criado corretamente

• Confirme que os dados iniciais foram inseridos

• Verifique os logs do PHP/MySQL




📚 Documentação Adicional

• README.md - Guia de instalação detalhado

• db/saepsaude.sql - Schema do banco de dados




🤝 **Contribuir**

Contribuições são bem-vindas! Para contribuir:

1.
Fork o repositório

2.
Crie uma branch para sua feature (git checkout -b feature/AmazingFeature)

3.
Commit suas mudanças (git commit -m 'Add some AmazingFeature')

4.
Push para a branch (git push origin feature/AmazingFeature)

5.
Abra um Pull Request

Diretrizes

• Mantenha o código limpo e bem documentado

• Siga o padrão de codificação existente

• Adicione testes para novas funcionalidades

• Atualize a documentação conforme necessário

