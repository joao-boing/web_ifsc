<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Questão 6 - Par ou Ímpar</title>
</head>
<body>
    <form action="" method="GET">
        <label for="numero">Número</label>
        <input id="numero" type="text" name="num">
        <input type="submit" value="Verificar">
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
                $ehPar = false;

                if ($numero % 2 == 0) {

                    $ehPar = true;
                }

                echo "Número informado: " . $numero . "<br>";

                if ($ehPar) {

                    echo "Resultado: Par<br>";
                } else {
                    
                    echo "Resultado: Ímpar<br>";
                }
            }
        }
    ?>
</body>
</html>
