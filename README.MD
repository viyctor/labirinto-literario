# LABIRINTO LITERÁRIO
### Livraria virtual de ficção desenvolvida em PHP

**PROJETO ACADÊMICO**

- Instituição: Instituto Federal da Bahia (IFBA) – Campus Eunápolis.
- Disciplina: Programação Web II.
- Curso: Técnico Integrado em Informática.
- Turma: EI-32.
- Professor: Marco Paranhos.

---

**INTEGRANTES:**
- João Victor Santos da Silveira
- Yasmim Santos Jardim

---

## 1. SOBRE O PROJETO

O Labirinto Literário é uma livraria virtual voltada para a venda de livros de ficção, como romance, fantasia, ficção científica, suspense, horror, clássicos, contos e outros gêneros.

O objetivo do projeto é criar um site que funcione de forma parecida com uma loja virtual de verdade. Nele, o visitante pode visualizar os livros disponíveis, pesquisar por algum título, adicionar produtos ao carrinho, criar uma conta, fazer login e finalizar uma compra.

O projeto foi desenvolvido como trabalho acadêmico da disciplina de Programação Web II, do Curso Técnico Integrado em Informática, turma EI-32, sob orientação do professor Marco Paranhos. O objetivo foi colocar em prática os conteúdos que aprendemos sobre desenvolvimento web, utilizando principalmente JavaScript, PHP e MySQL (Banco de Ddos).

Durante o desenvolvimento, trabalhamos com:
- Integração entre HTML, CSS, JavaScript e PHP.
- Cadastro de usuários, login e controle de sessões.
- Operações de CRUD utilizando MySQL.
- Envio de fotos para o perfil dos usuários.
- Envio de e-mails utilizando PHPMailer.
- Cuidados com a segurança e validação dos dados.

Um dos destaques da página inicial é a pré-venda do livro **"Um Cardo-Azul"**, de Helaine Araújo, que aparece junto com uma promoção de Kindle.

---

## 2. O QUE O SISTEMA FAZ

O site possui algumas funções que podem ser utilizadas por qualquer visitante e outras que precisam de uma conta.

**Para quem está visitando o site:**
- Visualizar os 183 livros disponíveis no catálogo.
- Filtrar os livros por uma das 12 categorias.
- Pesquisar livros pelo título, autor ou categoria.
- Ver informações de cada livro, como sinopse, editora, edição e quantidade de páginas.
- Adicionar livros ao carrinho.

**Para quem possui uma conta:**
- Criar uma conta em duas etapas, preenchendo os dados pessoais e depois criando um login e uma senha.
- Entrar e sair da conta.
- Finalizar uma compra escolhendo entre cartão de crédito, Pix ou boleto bancário.
- Visualizar a confirmação da compra e o número do pedido.
- Receber e-mails de boas-vindas após o cadastro, com os detalhes de cada compra e um aviso quando a senha for alterada.
- Alterar informações pessoais, endereço, e-mail e foto na página "Meu perfil".
- Alterar a senha da conta, informando a senha atual. Depois da troca, o sistema envia um e-mail de aviso.
- Consultar o histórico de compras, com todos os pedidos já feitos, os livros de cada um, o valor e a forma de pagamento.
- Excluir a própria conta, junto com os dados e o histórico de compras.

**Observação:** As formas de pagamento são apenas simuladas. Nenhum valor é cobrado de verdade.

---

## 3. COMO O SISTEMA FUNCIONA

### 3.1. A vitrine

Quando o usuário entra no site, a página inicial (`index.php`) carrega a estrutura da vitrine. Depois, o JavaScript (`js/main.js`) solicita os livros ao arquivo `listar-livros.php`, que busca as informações no banco de dados e retorna os resultados em formato JSON.

Com essas informações, o JavaScript monta os cards dos livros na tela e também controla a busca, os filtros por categoria, os detalhes dos livros e o carrinho.

Os produtos adicionados ao carrinho ficam armazenados no `sessionStorage` do navegador. Eles só são enviados para o banco de dados quando a compra é finalizada.

### 3.2. Comprar sem estar logado

Caso o visitante tente comprar um livro ou adicioná-lo ao carrinho sem estar logado, o sistema guarda essa ação e direciona o usuário para a página de login.

Depois que ele entra na conta, o livro que havia escolhido é adicionado automaticamente ao carrinho.

### 3.3. Cadastro em duas etapas

O cadastro foi dividido em duas partes para organizar melhor o preenchimento das informações.

**Primeira etapa (`cadastro-dados.php` / `salvar-usuario.php`):**

O usuário informa seus dados pessoais, como nome, CPF, e-mail, endereço, CEP e estado.

O sistema verifica se as informações estão corretas. No caso do CPF, também é feito o cálculo dos dígitos verificadores. Se o usuário enviar uma foto, ela passa por uma verificação de formato e tamanho antes de ser guardada temporariamente.

Nessa etapa, os dados ainda não são enviados para o banco. Eles ficam armazenados na sessão.

**Segunda etapa (`cadastro-acesso.php` / `salvar-acesso.php`):**

O usuário escolhe seu login e sua senha.

Depois da validação, os dados pessoais e as informações de acesso são salvos juntos no banco de dados, utilizando uma transação. Assim, se acontecer algum erro, nenhum dos dois cadastros fica incompleto.

Quando tudo é concluído, a foto temporária passa para a pasta definitiva e o sistema envia um e-mail de boas-vindas.

### 3.4. Login

O arquivo `processa-entrar.php` verifica se o login informado existe no banco de dados e confere a senha utilizando `password_verify()`.

Se as informações estiverem corretas, o sistema inicia a sessão do usuário, gera um novo código de sessão por segurança e o direciona novamente para a loja.

Caso exista algum erro no login, o usuário é direcionado para a página `erro.php`.

### 3.5. Compra

Na página `confirmar-compra.php`, o usuário consegue conferir os livros que estão no carrinho, o valor total e escolher a forma de pagamento.

Depois, o arquivo `salvar-venda.php` recebe as informações e registra a compra no banco de dados.

Uma parte importante desse processo é que o sistema não utiliza os preços enviados pelo navegador. Ele consulta o valor de cada livro diretamente no banco de dados e calcula novamente o total da compra. Isso evita que alguém consiga alterar os preços pelo próprio navegador.

A venda e os itens comprados são registrados dentro de uma mesma transação, evitando que uma compra fique salva sem seus respectivos produtos.

Cada pedido também recebe um número formado pela data, hora e três números aleatórios.

Depois que a compra é registrada, o sistema tenta enviar um e-mail com a confirmação do pedido e direciona o usuário para a página `sucesso.php`.

Se acontecer algum problema no envio do e-mail, a compra continua registrada normalmente e o erro fica salvo no log do PHP.

### 3.6. Perfil

Na página `perfil.php`, o usuário consegue visualizar e alterar suas informações pessoais. As alterações são processadas pelo arquivo `processa-perfil.php`.

Também é possível atualizar a foto de perfil, que aceita os formatos JPG, PNG e WEBP, com tamanho máximo de 2 MB.

O CPF não pode ser alterado pelo usuário.

Caso queira excluir a conta, ele pode fazer isso na própria página. O sistema solicita uma confirmação e utiliza um token de segurança (CSRF) para verificar a solicitação.

A exclusão é feita dentro de uma transação, removendo os dados pessoais, as informações de acesso, as vendas, os itens das vendas e a foto de perfil.

### 3.7. Alterar senha

Na página `alterar-senha.php`, o usuário informa a senha atual, a nova senha e repete a nova senha. O pedido é processado pelo arquivo `processa-senha.php`.

Antes de trocar, o sistema confere o token de segurança (CSRF) e verifica se a senha atual está correta com `password_verify()`. A nova senha precisa ter pelo menos 6 caracteres (a mesma regra do cadastro), ser igual à confirmação e ser diferente da atual.

Se tudo estiver certo, a nova senha é salva com `password_hash()`, o código da sessão é renovado e o sistema envia um e-mail de aviso para o endereço cadastrado no perfil. O e-mail informa a data e a hora da alteração e orienta quem não reconhece a troca a responder para a loja. A senha nunca é enviada por e-mail.

Se o usuário não tiver e-mail cadastrado, ou se o envio falhar, a senha continua alterada e uma mensagem avisa o que aconteceu.

### 3.8. Histórico de compras

A página `historico.php` mostra todos os pedidos do usuário que está logado, do mais recente para o mais antigo. Cada pedido exibe o número, a data e a hora, os livros comprados com quantidade e preço, a forma de pagamento e o total. No topo aparecem a quantidade de pedidos e o total gasto.

A consulta usa o login da sessão, então cada usuário vê somente as próprias compras. Se ainda não houver nenhuma, a página mostra uma mensagem com o link para a vitrine. Os links para o histórico ficam no perfil, na vitrine e na página de compra confirmada.

---

## 4. TECNOLOGIAS UTILIZADAS

Durante o desenvolvimento do projeto, foram utilizadas as seguintes tecnologias:

- **PHP:** responsável pela parte do servidor e pelo funcionamento das principais funções do sistema.
- **MySQL / MariaDB:** utilizado para armazenar os dados dos usuários, livros e compras.
- **HTML e CSS:** utilizados para criar e organizar as páginas do site.
- **JavaScript:** responsável pela vitrine, pesquisa, filtros e funcionamento do carrinho.
- **PHPMailer 6.10.0:** biblioteca utilizada para enviar e-mails pelo SMTP do Gmail.
- **XAMPP:** utilizado para executar o projeto localmente, através do Apache e do MySQL.

---

## 5. ESTRUTURA DE PASTAS

Abaixo está a organização dos principais arquivos e pastas do projeto:

```text
Labirinto Literario/
├── index.php                (página inicial e vitrine)
├── login.php                (página de login)
├── cadastro-dados.php       (cadastro - primeira etapa)
├── cadastro-acesso.php      (cadastro - segunda etapa)
├── perfil.php               (edição do perfil)
├── alterar-senha.php        (formulário para alterar a senha)
├── historico.php            (histórico de compras do usuário)
├── confirmar-compra.php     (confirmação da compra)
├── sucesso.php              (compra finalizada)
├── erro.php                 (página de erro)
├── sair.php                 (logout)
├── listar-livros.php        (consulta e retorna os livros em JSON)
│
├── salvar-usuario.php       (valida e guarda os dados do cadastro)
├── salvar-acesso.php        (valida login e senha e salva o cadastro)
├── processa-entrar.php      (processa o login)
├── processa-perfil.php      (atualiza os dados do perfil)
├── processa-senha.php       (altera a senha e envia o aviso por e-mail)
├── excluir-conta.php        (exclui a conta do usuário)
├── salvar-venda.php         (registra a compra e seus itens)
│
├── funcoes.php              (funções auxiliares e validação de CPF)
├── enviar-email.php         (envio de e-mails com PHPMailer)
├── banco.sql                (criação e preenchimento das tabelas)
│
├── banco/
│   ├── cons.php             (dados de conexão com o banco)
│   └── DLL.php              (funções de conexão e acesso ao banco)
│
├── lib/PHPMailer/           (biblioteca de envio de e-mails)
├── css/                     (arquivos de estilo)
├── js/                      (arquivos JavaScript)
└── img/                     (imagens, capas e fotos de perfil)
```

---

## 6. BANCO DE DADOS

O banco de dados utilizado no projeto possui o nome `labirinto-literario`.

Ele é composto pelas seguintes tabelas:

- **usuarios:** armazena os dados pessoais dos usuários, como nome, CPF, endereço, e-mail e foto.
- **acesso:** guarda o login e a senha dos usuários, junto com o CPF utilizado para relacionar as informações.
- **livros:** armazena os dados dos livros disponíveis na loja, como título, autor, preço, categoria, imagem e sinopse.
- **vendas:** registra as compras realizadas, incluindo o número do pedido, usuário, data, forma de pagamento e valor total.
- **venda_itens:** guarda os livros que fazem parte de cada compra, com informações como título, autor, preço e quantidade.

**Relacionamento entre as tabelas:**

- A tabela `usuarios` se relaciona com `acesso` através do CPF. Assim, cada cadastro possui suas informações pessoais e seus dados de login.
- A tabela `vendas` guarda o login do usuário responsável pela compra.
- A tabela `venda_itens` guarda os produtos de cada venda, utilizando o `venda_id` para identificar a qual compra pertencem.

Também copiamos o título, o autor e o preço do livro para a tabela de itens no momento da compra. Dessa forma, o histórico continua mostrando as informações daquela compra mesmo que os dados do livro sejam alterados depois.

---

## 7. COMO EXECUTAR O PROJETO

Para executar o Labirinto Literário no computador, é necessário ter o XAMPP instalado.

Siga os passos abaixo:

1. Copie a pasta `Labirinto Literario` para dentro de `C:\xampp\htdocs\`.
2. Abra o XAMPP e inicie o Apache e o MySQL.
3. Acesse o phpMyAdmin pelo endereço: `http://localhost/phpmyadmin`.
4. Crie um novo banco de dados com o nome `labirinto-literario`.
5. Selecione o banco criado e importe o arquivo `banco.sql`. Ele cria as tabelas e já adiciona os 183 livros do catálogo.
6. Caso necessário, abra o arquivo `banco/cons.php` e confira os dados de conexão, como usuário, senha e porta do MySQL. Atualmente, o projeto está configurado para utilizar a porta 3307.
7. Depois de configurar tudo, acesse o site pelo endereço:

`http://localhost/Labirinto%20Literario/index.php`

Pronto! O site já poderá ser utilizado localmente.

---

## 8. CONFIGURAÇÃO DO ENVIO DE E-MAIL

O projeto utiliza o SMTP do Gmail para enviar os e-mails de boas-vindas, de confirmação das compras e de aviso de alteração de senha.

Por segurança, a senha do e-mail não fica dentro da pasta do projeto. Para configurar o envio, siga os passos:

**1. Criar uma senha de aplicativo**

Na Conta Google, ative a verificação em duas etapas e crie uma senha de aplicativo pelo endereço:

`https://myaccount.google.com/apppasswords`

Não utilize a senha normal da sua conta Google.

**2. Criar o arquivo de configuração**

Crie a pasta `C:\xampp\config`, fora da pasta `htdocs`.

Dentro dela, crie um arquivo chamado `smtp.php` e coloque o seguinte conteúdo, substituindo pelos seus dados:

```php
<?php
return [
    'usuario' => 'seu-email@gmail.com',
    'senha'   => 'sua-senha-de-aplicativo',
];
```

**3. Conferir a configuração do PHP**

Verifique se a extensão `openssl` está ativada no arquivo `php.ini`. Depois, reinicie o Apache pelo XAMPP.

**4. Testar o envio**

Faça um cadastro e depois uma compra para verificar se os e-mails estão sendo enviados corretamente.

Caso o arquivo `smtp.php` não exista ou aconteça algum erro no envio, o cadastro e a compra continuam funcionando normalmente. O erro poderá ser consultado no log do PHP:

`C:\xampp\apache\logs\error.log`

**Caso o banco já tenha sido criado anteriormente:**

Se a tabela `usuarios` ainda não possuir a coluna de e-mail, execute o comando abaixo no phpMyAdmin:

```sql
ALTER TABLE usuarios ADD COLUMN email VARCHAR(150) DEFAULT NULL AFTER cep;
```

Os usuários que já estavam cadastrados podem adicionar o e-mail posteriormente pela página "Meu perfil".

---

## 9. SEGURANÇA DO SISTEMA

Durante o desenvolvimento, também tivemos o cuidado de implementar algumas medidas para deixar o sistema mais seguro e evitar problemas com os dados dos usuários.

Entre elas estão:

- As senhas são protegidas utilizando `password_hash()` e verificadas com `password_verify()`, evitando que sejam armazenadas em texto puro.
- As consultas que recebem informações dos usuários utilizam `prepare()` e `bind_param()`, ajudando a evitar ataques de SQL Injection.
- O preço dos livros é consultado diretamente no banco de dados, evitando alterações feitas pelo navegador.
- Os dados informados no cadastro, como CPF, e-mail e senha, são verificados também pelo PHP, e não apenas pelo JavaScript.
- As fotos enviadas para o perfil passam por uma verificação do tipo real do arquivo e possuem limite de 2 MB.
- A exclusão da conta e a alteração de senha utilizam um token CSRF para evitar solicitações feitas sem autorização.
- Para trocar a senha é preciso informar a senha atual, e o usuário recebe um e-mail de aviso depois da troca. A senha não é enviada no e-mail.
- O histórico de compras consulta somente as vendas do login que está na sessão, e todos os dados exibidos passam por `htmlspecialchars()`.
- O código da sessão é renovado quando o usuário realiza o login e quando altera a senha.
- Os erros relacionados ao banco de dados não são exibidos diretamente para o usuário, ficando registrados apenas nos logs.
- A senha utilizada para enviar os e-mails fica fora da pasta do projeto, em `C:\xampp\config\smtp.php`, evitando que seja publicada junto com os arquivos do site.

---

## 10. OBSERVAÇÕES

- O sistema de pagamento é apenas uma simulação. Ele não possui conexão com bancos, operadoras de cartão ou serviços reais de Pix e boleto.
- Os 183 livros disponíveis na loja foram cadastrados manualmente no arquivo `banco.sql`.
- O projeto foi desenvolvido para funcionar localmente através do XAMPP.

**Labirinto Literário — Uma livraria para quem gosta de se perder em boas histórias.**