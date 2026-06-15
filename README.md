Clínica Médica - PHP MVC

Sistema de agendamento e gerenciamento de consultas médicas desenvolvido com foco no backend em PHP. O projeto adota a arquitetura MVC sem a utilização de frameworks, apenas PHP puro, com foco em persistência segura, integridade de banco de dados e orientação a objetos estrita. A stack utilizada foi PHP 8, MySQL e HTML5/CSS.

O objetivo desse projeto desenvolvido na universidade Positivo, foi desenvolver noções de arquitetura e regras de negócio, especialmente no que se trata de validações. Características técnicas que desenvolvi nesse projeto:

- Aprofundamento em padrão MVC.
- Prevenção de SQL Injection
- Autenticação com hash e sessões regeneradas no login.
- Proteção via token CSRF
- Regras de negócio e validações: impedir duplicidade de agenda para médicos e pacientes simultaneamente, validação estrita de unicidade de chaves (CPF/CRM) considerando contextos de inserção e atualização, higienização de dados de entrada diretamente na camada Model.

CRUDs
- Usuários (Entidade de um funcionário da cliníca, é esse quem controla os fluxos de editar, cadastrar, listar e excluir)
- Pacientes
- Médicos
- Consultas

Como Executar Localmente:

1. Importe o schema do banco de dados (fornecido na raiz do projeto) no banco do seu computador (se não for MySQL, vai ter que editar no Conn.php).
2. Acesse a pasta dal/conexao_db/ e renomeie o arquivo Conn_exemplo.php para Conn.php.
3. Configure as credenciais de acesso ao banco no arquivo dal/conexao_db/Conn.php.
4. Adicione o repositório no diretório de execução do seu servidor de php e execute.

Desenvolvido por Luciano.