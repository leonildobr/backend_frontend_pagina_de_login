# Sistema de Login e Landing Page

## Objetivo
Este projeto tem como objetivo criar um sistema de autenticação direto e funcional. O fluxo principal consiste em uma página de login em HTML que, ao ter as credenciais validadas com sucesso, redireciona o usuário para uma landing page genérica e responsiva. 

O projeto serve como uma base prática para a integração entre interfaces web e bancos de dados relacionais utilizando processamento do lado do servidor.

## Tecnologias Utilizadas
*   **Front-end:** HTML5 e CSS3 (para estruturação e estilização das páginas de login e da landing page).
*   **Back-end:** PHP (responsável por consultar o banco de dados, validar credenciais, gerenciar sessões e modificar o conteúdo exibido dinamicamente).
*   **Banco de Dados:** MySQL (para armazenar de forma persistente os registros e senhas dos usuários).

## Regras de Negócio

1.  **Feedback Visual:** Em caso de falha na autenticação (usuário inexistente ou senha incorreta), o sistema deve impedir o acesso e retornar uma mensagem de erro clara e amigável na própria tela de login.
2.  **Exibição Dinâmica:** A landing page deve utilizar o PHP para renderizar informações de acordo com o usuário logado (ex: "Bem-vindo, [Nome do Usuário]").

## Importante:
os arquivos PHP foram testados com apache via XAMPP

## Próximos Passos
- [ ] Modelar e criar o banco de dados e a tabela de usuários no MySQL.
- [X] Criar a estrutura das páginas (Login e Landing Page) com HTML e CSS.
- [ ] Configurar a conexão do PHP com o banco de dados.
- [X] Implementar a lógica de validação de login e criação de sessão.
