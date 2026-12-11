Projeto: Mundial 2026
Unidade Curricular: Laboratório de Sistemas e Serviços Web (LSSW)
Estudante: Alexandre Fernandes
N.º de estudante: 2304363

------------------------------------------------------------
1. REQUISITOS
------------------------------------------------------------

Para executar o projeto é necessário ter instalado:
- XAMPP
- Apache
- MySQL/MariaDB
- PHP

O projeto foi desenvolvido e testado em ambiente local com XAMPP.

------------------------------------------------------------
2. INSTALAÇÃO DO PROJETO
------------------------------------------------------------

1. Copiar a pasta "mundial2026" para:
   C:\xampp\htdocs\

2. Iniciar no XAMPP:
   - Apache
   - MySQL

3. Abrir o phpMyAdmin:
   http://localhost/phpmyadmin

4. Importar o ficheiro SQL:
   mundial2026_2304363.sql

O script SQL cria e inicializa a base de dados, incluindo o utilizador "lei", as permissões necessárias, as tabelas e os dados iniciais.

Nota: o ficheiro SQL deve ser importado com um utilizador com permissões administrativas, por exemplo o utilizador root do MySQL/MariaDB.

------------------------------------------------------------
3. BASE DE DADOS
------------------------------------------------------------

Nome da base de dados:
   mundial2026_2304363

Utilizador assumido para as operações:
   lei

Password:
   lssweb#26

O ficheiro db.php está configurado para usar este utilizador.

------------------------------------------------------------
4. PÁGINA INICIAL
------------------------------------------------------------

Depois de importar a base de dados, abrir no browser:
   http://localhost/mundial2026/index.html

------------------------------------------------------------
5. PÁGINAS PRINCIPAIS
------------------------------------------------------------

Página inicial:
   http://localhost/mundial2026/index.html

Grupos dinâmicos:
   http://localhost/mundial2026/grupos.php

Equipas dinâmicas:
   http://localhost/mundial2026/equipas.php

Calendário:
   http://localhost/mundial2026/calendario.html

Estádios:
   http://localhost/mundial2026/estadios.html

Favoritos:
   http://localhost/mundial2026/favoritos.html

Sobre / Server-side info:
   http://localhost/mundial2026/about.html

Backoffice:
   http://localhost/mundial2026/backoffice.php

------------------------------------------------------------
6. BACKOFFICE
------------------------------------------------------------

A página backoffice.php permite inserir novos registos completos de seleções na base de dados.

Campos disponíveis:

- Nome da seleção
- Grupo
- Ranking FIFA
- Participações em Mundiais
- Confederação
- Chave de tradução (opcional)

A chave de tradução é opcional. Se for preenchida, não pode repetir uma chave já associada a outra seleção.

------------------------------------------------------------
7. API REST
------------------------------------------------------------

Endpoint principal:
   http://localhost/mundial2026/api/equipas.php

Método GET:
   http://localhost/mundial2026/api/equipas.php

Exemplo com filtro por grupo:
   http://localhost/mundial2026/api/equipas.php?grupo=K

Exemplo com filtro por confederação:
   http://localhost/mundial2026/api/equipas.php?confederacao=UEFA

Exemplo com filtro por id:
   http://localhost/mundial2026/api/equipas.php?id=1


Método PUT:
O método PUT permite atualizar dados de uma equipa existente, como ranking FIFA, participações, confederação ou chave de tradução.
Não é obrigatório enviar todos os campos; basta indicar o nome ou id da equipa e os campos a atualizar.

Exemplo de pedido JSON:
{
  "nome": "Portugal",
  "ranking": 5,
  "participacoes": 8
}

Resposta esperada:
{
  "mensagem": "Equipa atualizada com sucesso."
}

------------------------------------------------------------
8. FUNCIONALIDADES IMPLEMENTADAS
------------------------------------------------------------

- Estrutura HTML/CSS/JavaScript
- Sistema de tradução PT/EN
- Modo claro/escuro
- Base de dados MySQL/MariaDB
- Páginas PHP dinâmicas
- Backoffice para inserção de dados
- API REST com GET e PUT
- Dados das seleções organizados por grupos e confederações
- Informação de ranking FIFA e participações em Mundiais
- Imagens dos estádios apresentadas ao clicar nos cartões da página Estádios
- Secção "Server-side info" no about.html

------------------------------------------------------------
9. NOTA
------------------------------------------------------------

Este projeto é um trabalho académico e não representa a FIFA ou qualquer entidade oficial.