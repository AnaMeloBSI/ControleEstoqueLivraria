# ControleEstoqueLivraria

# 📚 Sistema de Controle de Estoque — Livraria

## Sobre o projeto

Este projeto foi desenvolvido como atividade acadêmica do curso de Sistemas de Informação, com o objetivo de criar um sistema web para gerenciamento e controle de estoque de uma livraria.

O sistema permite cadastrar, consultar, editar e excluir livros, controlar a quantidade de exemplares disponíveis e identificar produtos com estoque crítico, facilitando a organização e o gerenciamento do estoque.

## Funcionalidades

- Cadastro e autenticação de usuários;
- Cadastro de novos livros;
- Edição e exclusão de livros;
- Controle de entrada e saída de exemplares;
- Pesquisa por título, SKU, gênero e editora;
- Configuração do limite de estoque crítico;
- Alertas de estoque crítico;
- Filtro de livros com estoque crítico;
- Painel com indicadores de estoque;
- Gerenciamento de estoque por usuário.

## Tecnologias utilizadas

- HTML5;
- CSS3;
- JavaScript;
- PHP;
- MySQL;
- Git e GitHub;
- XAMPP;
- InfinityFree.

## Acesso ao sistema

O sistema está hospedado na plataforma InfinityFree e pode ser acessado pelo seguinte endereço:

https://controleestoquelivraria.gt.tc/

Para utilizar o sistema, basta realizar o cadastro de um usuário e efetuar o login.

## Banco de dados

O banco de dados foi desenvolvido utilizando MySQL e possui duas tabelas principais:

- `usuarios`: armazena as informações dos usuários cadastrados.
- `itens_estoque`: armazena as informações dos livros e suas respectivas quantidades.

O arquivo `banco.sql`, disponível neste repositório, contém a estrutura do banco de dados e 20 livros fictícios para demonstração e testes do sistema.

## Como executar o projeto localmente

### Pré-requisitos

- XAMPP instalado;
- Apache;
- MySQL;
- Navegador web.

### Instalação

1. Baixe ou clone este repositório.
2. Coloque a pasta do projeto dentro da pasta `htdocs` do XAMPP.
3. Abra o painel de controle do XAMPP.
4. Inicie os serviços Apache e MySQL.
5. Acesse http://localhost/phpmyadmin
6. Importe o arquivo `banco.sql`.
7. Confira as configurações do arquivo `db.php`.
8. Acesse o sistema pelo endereço:

http://localhost/ControleEstoqueLivraria/

### Configuração local do banco de dados

O arquivo `db.php` está configurado para execução local:

- Host: localhost
- Banco de dados: controle_estoque
- Usuário: root
- Senha: vazia (configuração padrão do XAMPP)

As credenciais utilizadas na hospedagem online não estão disponíveis neste repositório por motivos de segurança.

## Finalidade do projeto

O projeto possui finalidade acadêmica e busca aplicar os conhecimentos adquiridos na disciplina de Desenvolvimento Web, integrando o desenvolvimento de interfaces, a programação back-end e a utilização de bancos de dados relacionais.

## Instituição

Instituto Federal do Norte de Minas Gerais — IFNMG  
Campus Januária  
Curso: Sistemas de Informação  
Disciplina: Desenvolvimento Web  
Tema 3 — Controle de Estoque
