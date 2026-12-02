<?php require "conexao.php"; ?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Questão 15 - Inserir</title>
</head>
<body>
    <form action="" method="POST">
        <label for="nome">Nome</label>
        <input id="nome" type="text" name="nome"><br>
        <label for="email">E-mail</label>
        <input id="email" type="text" name="email"><br>
        <label for="telefone">Telefone</label>
        <input id="telefone" type="text" name="telefone"><br>
        <input type="submit" value="Cadastrar">
    </form>

    <?php
        if (isset($_POST["nome"]) && isset($_POST["email"]) && isset($_POST["telefone"])) {
            $nome = trim($_POST["nome"]);
            $email = trim($_POST["email"]);
            $telefone = trim($_POST["telefone"]);

            if ($nome == "") {

                echo "Digite o nome<br>";
            } else if ($email == "") {

                echo "Digite o e-mail<br>";
            } else if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

                echo "E-mail inválido<br>";
            } else {

                $stmt = $conn->prepare("INSERT INTO usuarios (nome, email, telefone) VALUES (?, ?, ?)");
                $stmt->bind_param("sss", $nome, $email, $telefone);

                if ($stmt->execute()) {

                    echo "Cadastro realizado com sucesso!<br>";
                } else {
                    
                    echo "Erro ao cadastrar: " . $stmt->error . "<br>";
                }

                $stmt->close();
            }
        }
    ?>

    <a href="16_listar.php">Ver cadastros</a>
</body>
</html>
