<?php require "conexao.php"; ?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Questão 16 - Listar</title>
    <style>
        table { border-collapse: collapse; }
        th, td { border: 1px solid #999; padding: 6px 12px; }
        th { background: #eee; }
    </style>
</head>
<body>
    <h1>Usuários cadastrados</h1>

    <?php
        $resultado = $conn->query("SELECT * FROM usuarios");

        if (!$resultado) {

            echo "Erro na consulta: " . $conn->error . "<br>";
        } else {
            $linhas = $resultado->fetch_all(MYSQLI_ASSOC);
            if (count($linhas) == 0) {
                echo "A tabela está vazia<br>";
            }
            else {
                echo "<table>";

                echo "<tr><th>ID</th><th>Nome</th><th>E-mail</th><th>Telefone</th></tr>";

                for ($i = 0; $i < count($linhas); $i++) {
                    echo "<tr>";

                    echo "<td>" . $linhas[$i]["id"] . "</td>";

                    echo "<td>" . htmlspecialchars($linhas[$i]["nome"]) . "</td>";

                    echo "<td>" . htmlspecialchars($linhas[$i]["email"]) . "</td>";

                    echo "<td>" . htmlspecialchars($linhas[$i]["telefone"]) . "</td>";
                    
                    echo "</tr>";
                }

                echo "</table>";
            }
        }
    ?>

    <br>
    <a href="15_inserir.php">Novo cadastro</a>
</body>
</html>
