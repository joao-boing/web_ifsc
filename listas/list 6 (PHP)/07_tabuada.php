<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Questão 7 - Tabuada</title>
</head>
<body>
    <form action="" method="GET">
        <label for="numero">Número</label>
        <input id="numero" type="text" name="num">
        <input type="submit" value="Gerar tabuada">
    </form>

    <?php
        if (isset($_GET["num"])) {

            $texto = trim($_GET["num"]);

            if ($texto == "") {

                echo "Digite um número<br>";
            } else if (!is_numeric($texto)) {

                echo "Digite apenas números<br>";
            } else if (floatval($texto) != intval($texto)) {

                echo "Digite um número inteiro (sem vírgula ou ponto)<br>";
            } else {

                $numero = intval($texto);

                echo "Tabuada do " . $numero . "<br>";

                for ($i = 1; $i <= 10; $i++) {
                    
                    $resultado = $numero * $i;
                    echo $numero . " x " . $i . " = " . $resultado . "<br>";
                }
            }
        }
    ?>
</body>
</html>
