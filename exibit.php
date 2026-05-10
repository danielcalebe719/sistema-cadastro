<?php
// Início do código PHP

// Simulação de dados
$usuarios = [
    ["nome" => "João", "email" => "joao@exemplo.com"],
    // Cria o primeiro usuário com nome e e-mail

    ["nome" => "Maria", "email" => "maria@exemplo.com"],
    // Cria o segundo usuário com nome e e-mail

    ["nome" => "Pedro", "email" => "pedro@exemplo.com"]
    // Cria o terceiro usuário com nome e e-mail
];

// A variável $usuarios armazena um array com vários usuários
?>

<!DOCTYPE html>
<!-- Informa ao navegador que o documento está em HTML5 -->

<html lang="pt-br">
<!-- Início do documento HTML e define o idioma como português do Brasil -->

<head>
    <meta charset="UTF-8">
    <!-- Define codificação de caracteres para suportar acentos e caracteres especiais -->

    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Faz a página se adaptar corretamente a dispositivos móveis -->

    <title>Usuários Cadastrados</title>
    <!-- Define o título da aba do navegador -->
</head>

<body>
    <!-- Início do corpo da página -->

    <h1>Usuários Cadastrados</h1>
    <!-- Título principal exibido na página -->

    <table border="1">
        <!-- Cria uma tabela com borda de espessura 1 -->

        <tr>
            <!-- Início da linha de cabeçalho da tabela -->

            <th>Nome</th>
            <!-- Cabeçalho da coluna Nome -->

            <th>Email</th>
            <!-- Cabeçalho da coluna E-mail -->
        </tr>

        <?php foreach ($usuarios as $usuario): ?>
            <!-- Percorre o array $usuarios. A cada repetição, um usuário é armazenado na variável $usuario -->

            <tr>
                <!-- Cria uma linha da tabela para cada usuário -->

                <td><?php echo $usuario['nome']; ?></td>
                <!-- Exibe o nome do usuário na primeira coluna -->

                <td><?php echo $usuario['email']; ?></td>
                <!-- Exibe o e-mail do usuário na segunda coluna -->
            </tr>

        <?php endforeach; ?>
        <!-- Finaliza o laço foreach -->

    </table>
    <!-- Fim da tabela -->

</body>
<!-- Fim do corpo da página -->

</html>
<!-- Fim do documento HTML -->