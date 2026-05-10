<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Verifica se o formulário foi enviado usando o método POST

    // Recebe os dados do formulário
    $nome = $_POST['nome'];
    // Armazena na variável $nome o valor enviado pelo campo "nome"

    $email = $_POST['email'];
    // Armazena na variável $email o valor enviado pelo campo "email"

    $senha = $_POST['senha'];
    // Armazena na variável $senha o valor enviado pelo campo "senha"

    // Aqui, você pode salvar os dados no banco de dados, mas por enquanto apenas exibe.
    echo "<h1>Cadastro Realizado com Sucesso!</h1>";
    // Exibe um título na tela informando que o cadastro foi realizado com sucesso

    echo "<p>Nome: $nome</p>";
    // Exibe o nome informado pelo usuário

    echo "<p>E-mail: $email</p>";
    // Exibe o e-mail informado pelo usuário

    echo "<p>Senha: $senha</p>";
    // Exibe a senha informada pelo usuário
    // Atenção: isso não deve ser feito em sistemas reais, pois expor senha é um risco de segurança
}
?>