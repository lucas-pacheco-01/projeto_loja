# 🛒 Projeto Loja E-commerce MVC

Este é um projeto de um site de e-commerce completo, desenvolvido em PHP puro seguindo o padrão de arquitetura MVC (Model-View-Controller). A aplicação inclui cadastro de clientes e produtos, carrinho de compras, finalização de pedido e um painel de administração básico.

## ✨ Funcionalidades Principais

  * **Padrão MVC:** Código organizado com separação de responsabilidades.
  * **Autenticação:** Cadastro e Login de clientes.
  * **Autorização:** Níveis de acesso (Cliente vs. Admin).
  * **Catálogo:** Listagem de produtos a partir do banco de dados.
  * **Carrinho de Compras:** Adicionar, remover e atualizar quantidades (usando `$_SESSION`).
  * **Checkout:**
      * Seleção de endereço (cadastrado pelo cliente).
      * Cálculo de frete dinâmico (via JS/Fetch) com base no CEP.
      * Gravação do pedido e abatimento de estoque (usando Transações SQL).
  * **Frontend Otimizado:**
      * CSS e JS separados e carregados dinamicamente pelo template.
      * Integração com API (VIACEP) para preenchimento de endereço.

## 💻 Tecnologias Utilizadas

  * **PHP 8+**
  * **MySQL (via phpMyAdmin)**
  * **HTML5**
  * **CSS3** (com CSS global e modular)
  * **JavaScript (ES6+)** (para VIACEP e cálculo de frete via `fetch`)
  * **Composer** (para gerenciamento de dependências, ex: `phpdotenv`)

-----

## 🚀 Guia de Instalação e Execução

Siga estes passos para configurar e rodar o projeto em seu ambiente local.

### 1\. Pré-requisitos

  * **Servidor Local:** **XAMPP** (ou similar, como WAMP/MAMP) que forneça Apache, PHP e MySQL.
  * **Composer:** Necessário para instalar as dependências do projeto.
      * 📥 **[Clique aqui para baixar o Composer](https://getcomposer.org/download/)**
      * *Dica: Na instalação do Windows, basta clicar em "Next" até o fim. Ele deve detectar o seu PHP automaticamente.*

### 2\. Instalação

#### Passo 1: Obter o Código

1.  Clone este repositório ou baixe o arquivo `.zip` do projeto.
2.  Mova a pasta do projeto (ex: `projeto_loja`) para dentro da pasta raiz do seu servidor.
      * No XAMPP, o caminho padrão é `C:\xampp\htdocs\`.

#### Passo 2: Configurar o Banco de Dados

1.  Inicie o **Apache** e o **MySQL** no painel de controle do XAMPP.
2.  Abra seu navegador e acesse `http://localhost/phpmyadmin/`.
3.  Clique em **"Novo"** (New) na barra lateral.
4.  Crie um novo banco de dados:
      * **Nome:** `loja_db`
      * **Agrupamento (Collation):** `utf8mb4_general_ci`
5.  Clique em "Criar".
6.  Clique no banco `loja_db` recém-criado e vá para a aba **"Importar"**.
7.  Clique em "Escolher arquivo" e selecione o arquivo `loja_db.sql` (ou o nome do seu arquivo de exportação) que está na pasta raiz do projeto.
8.  Clique em **"Executar"** no final da página. Todas as tabelas serão criadas.

#### Passo 3: Configurar Variáveis de Ambiente

1.  Na pasta raiz do projeto (`C:\xampp\htdocs\projeto_loja\`), crie um arquivo chamado `.env`.

2.  Abra este novo arquivo `.env` e cole o conteúdo abaixo (para uma instalação padrão do XAMPP):

    ```ini
    # Configuração do Banco de Dados
    DB_HOST="localhost"
    DB_NAME="loja_db"
    DB_USER="root"
    DB_PASSWORD=""
    ```

#### Passo 4: Instalar Dependências

1.  Abra um terminal (CMD, PowerShell, etc.).
2.  Navegue até a pasta do projeto: `cd C:\xampp\htdocs\projeto_loja\`
3.  Execute o Composer para instalar as bibliotecas necessárias (como `phpdotenv`):
   
    ```bash
    composer install
    ```
   *(Isso criará a pasta `/vendor` no seu projeto).*

### 3\. Executando o Projeto

1.  Verifique se o Apache e o MySQL estão rodando.
2.  Abra seu navegador e acesse:
    **`http://localhost/projeto_loja/`**

O site deve carregar e exibir a lista de produtos.

-----

## 🧪 Como Testar as Funcionalidades

Para garantir que tudo está funcionando, siga este fluxo de teste:

1.  **Acessar Painel de Admin:**

      * Acesse a página de login: `.../index.php?rota=cliente&acao=login`
      * Use as credenciais de administrador pré-cadastradas:
          * **Email:** `admin@test.com`
          * **Senha:** `12345`
      * No cabeçalho, você verá o link **"(Admin) Cad. Produto"**.

2.  **Cadastrar Produtos:**

      * Acesse o link de admin e cadastre 2 ou 3 produtos.
      * Para o link da imagem, você pode usar uma URL externa ou criar a pasta `assets/img/produtos/` e usar um caminho local (ex: `assets/img/produtos/minhafoto.jpg`).

3.  **Fluxo do Cliente:**

      * Faça **Logout**.
      * Clique em **"Cadastre-se"**.
      * Preencha o formulário. Teste a **API VIACEP** digitando um CEP e saindo do campo (os campos de endereço devem ser preenchidos).
      * Faça **Login** com o novo cliente.

4.  **Fluxo de Compra:**

      * Na página inicial, adicione produtos ao carrinho.
      * Vá para o carrinho (`.../index.php?rota=carrinho&acao=ver`).
      * Teste as funções de **"Remover"** e **"Atualizar Quantidades"** (mude uma quantidade para `0` para ver se o item é removido).
      * Clique em **"Finalizar Compra"**.
      * Na tela de checkout, clique no seu endereço. Verifique se o **frete é calculado dinamicamente** (o valor deve mudar).
      * Clique em **"Confirmar e Pagar"**.

5.  **Verificação Final:**

      * Você deve ser levado à página de "Sucesso".
      * Seu carrinho deve estar vazio.
      * (Opcional) Verifique no phpMyAdmin:
          * A tabela `COMPRAS` deve ter um novo pedido.
          * A tabela `ITENS_COMPRA` deve ter os itens do pedido.
          * O `estoque` na tabela `PRODUTOS` deve ter diminuído.

