[replit.md](https://github.com/user-attachments/files/23311404/replit.md)
# Gerador de Currículo em PHP

## Visão Geral
Sistema completo de geração de currículo desenvolvido em PHP com interface HTML/CSS e funcionalidades dinâmicas usando JavaScript e jQuery.

## Data de Criação
03 de Novembro de 2025

## Tecnologias Utilizadas
- **Backend**: PHP 8.2
- **Frontend**: HTML5, CSS3
- **JavaScript**: jQuery 3.6.0
- **Servidor**: PHP Built-in Server

## Estrutura do Projeto
```
/
├── index.php           # Formulário principal de entrada
├── generate.php        # Processamento dos dados do formulário
├── curriculo.php       # Exibição do currículo gerado
├── css/
│   └── style.css      # Estilos da aplicação
├── js/
│   └── script.js      # Scripts jQuery para campos dinâmicos
├── .gitignore         # Arquivos ignorados pelo Git
└── replit.md          # Documentação do projeto
```

## Funcionalidades Implementadas

### Formulário de Entrada (index.php)
- Campos para dados pessoais (nome, email, telefone, endereço, cidade)
- Campo para objetivo profissional
- Seções dinâmicas para:
  - Experiências profissionais (cargo, empresa, período, descrição)
  - Formações acadêmicas (curso, instituição, ano, status)
  - Habilidades
  - Idiomas (nome e nível)

### Funcionalidades JavaScript/jQuery (script.js)
- Adicionar/remover campos dinamicamente para experiências
- Adicionar/remover campos dinamicamente para formações
- Adicionar/remover campos dinamicamente para habilidades
- Adicionar/remover campos dinamicamente para idiomas
- Validação básica do formulário
- Animações suaves ao adicionar/remover campos
- Confirmação ao limpar formulário

### Processamento Backend (generate.php)
- Validação server-side robusta de campos obrigatórios (nome, email, telefone)
- Validação de formato de e-mail
- Sanitização de dados de entrada com htmlspecialchars
- Tratamento de erros com mensagens de feedback
- Preservação de dados do formulário em caso de erro
- Armazenamento seguro em sessão PHP
- Redirecionamento para página de exibição

### Exibição do Currículo (curriculo.php)
- Layout profissional e formatado
- Validação de dados essenciais antes de exibir
- Exibição organizada de todas as seções
- Botão para impressão/salvamento em PDF
- Design responsivo e otimizado para impressão
- Proteção contra acesso com dados inválidos

## Características de Design
- Interface moderna com gradientes
- Design responsivo (mobile-friendly)
- Estilos profissionais para o currículo
- Otimização para impressão
- Animações suaves e transições

## Como Usar
1. Acesse o formulário em `index.php`
2. Preencha os dados pessoais (campos obrigatórios: nome, email, telefone)
3. Adicione experiências, formações, habilidades e idiomas usando os botões "+Adicionar"
4. Clique em "Gerar Currículo" para processar os dados
5. Visualize o currículo formatado
6. Use o botão "Imprimir/Salvar PDF" para salvar o documento

## Servidor
O projeto roda no servidor PHP embutido na porta 5000.

## Arquitetura
- **Padrão**: MVC simplificado
- **Sessões PHP**: Armazenamento temporário de dados
- **Separação de responsabilidades**: Formulário, processamento e visualização em arquivos separados
