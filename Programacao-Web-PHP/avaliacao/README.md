# Projeto API PHP

API simples que gerencia **Categorias**, **Produtos** e **Vendas**.

# Pré Requisitos

Para começar é necessário:

- Ativar os módulos **Apache** e **MySQL** no **XAMPP**.  
- Ter os arquivos do projeto dentro da pasta **htdocs** na pasta `Programacao-Web-PHP` *(no meu caso, é apenas jogar a pasta `Programacao-Web-App` dentro de `htdocs`)*.

# Configuração do Banco de Dados

1. Rode o script `script_atividade_db.sql` para criar as tabelas e registros iniciais.  
2. Caso necessário, abra o arquivo `Config/Database.php` e altere a porta do MySQL *(padrão utilizada: 3306)*.

# Funcionamento

O funcionamento do código começa ao entrar na URL: `http://localhost/Programacao-Web-PHP/avaliacao/`

- Dentro do menu, é possível navegar pelas **Views** apenas pelos botões da tela.  
- Na lista, você pode:
  - Ver mais informações clicando no nome do item.  
  - Excluir um item clicando em **Excluir**.  
  - Criar um novo item clicando em **Criar**.  
  - Editar um item clicando em **Editar** após selecioná-lo.  
- Para alternar entre listas, clique nos botões **Categorias** ou **Produtos**.  
- No formulário de criação, preencha os dados do item e salve no banco, ou volte para a lista geral clicando em **Voltar**.

# Acesso ao Painel

- **Email:** admin@admin  
- **Senha:** admin

# Autores

Luis Gustavo Toni Marques  
Pedro Henrique Floriano Martins