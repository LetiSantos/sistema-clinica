# Sistema de Gestão de Clínica — PHP + MySQL

## 1. O que há em cada pasta?

- `index.php`: ponto de entrada; organiza o carregamento do sistema.
- `config/database.php`: configura e realiza a conexão PDO com o MySQL.
- `config/tables.php`: define os módulos, campos e relacionamentos usados nos formulários.
- `includes/helpers.php`: funções auxiliares, como escape de HTML e mensagens.
- `includes/field_renderer.php`: cria os campos HTML de acordo com a configuração.
- `includes/actions.php`: processa cadastro, edição e exclusão.
- `views/layout.php`: estrutura geral da página.
- `views/dashboard.php`: painel inicial com os contadores.
- `views/table_page.php`: formulário e listagem de cada módulo.
- `assets/style.css`: aparência e responsividade.
- `database/database.sql`: criação das tabelas do banco.

## 2. Como instalar no XAMPP

1. Extraia a pasta `clinica_mysql_organizado` para `C:\xampp\htdocs\`.
2. Abra o XAMPP e inicie **Apache** e **MySQL**.
3. Entre em `http://localhost/phpmyadmin`.
4. Abra a opção **Importar** e selecione `database/database.sql`.
5. Confira usuário e senha em `config/database.php` (padrão XAMPP: `root` e senha vazia).
6. Acesse `http://localhost/clinica_mysql_organizado/`.

## 3. CPF

No cadastro de Pessoa, o CPF:
- aceita somente números;
- exige exatamente 11 algarismos;
- é validado no navegador e novamente no PHP;
- permanece como texto no banco (`CHAR(11)`) para preservar zeros à esquerda.

A validação PHP é a proteção principal; a validação do navegador melhora a experiência, mas pode ser contornada.

## 4. Ordem recomendada de cadastro

1. Pessoa
2. Paciente e/ou Funcionário
3. Recepcionista, Enfermeiro ou Médico
4. Especialidade
5. Consulta
6. Exame e Procedimento
7. Cobrança
8. Pagamento

## 5. Observações

- O sistema usa PHP com PDO e consultas preparadas para os valores enviados pelos formulários.
- O banco mantém as 14 tabelas do modelo fornecido.
- As tabelas de associação `medico_especialidade` e `exame_procedimento` existem no banco, mas ainda não possuem telas próprias de cadastro nesta versão.
- É um projeto acadêmico/demonstrativo. Não use dados reais de pacientes sem implementar autenticação, autorização, proteção CSRF, auditoria e controles adequados à LGPD.
- Se já existir um banco `clinica_db`, faça backup antes de importar o SQL.
