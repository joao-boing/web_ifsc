<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Questão 8 - Soma</title>
</head>
<body>
    <form action="" method="GET">
        <label for="numeros">Números (separados por espaço)</label>
        <input id="numeros" type="text" name="num">
        <input type="submit" value="Somar">
    </form>

    <?php
        if (isset($_GET["num"])) {

            $texto = trim($_GET["num"]);

            if ($texto == "") {

                echo "Digite os números<br>";
            } else {

                $num = explode(" ", $texto);
                $soma = 0;
                $temErro = false;

                for ($i = 0; $i < count($num); $i++) {

                    if ($num[$i] == "") {

                        continue;
                    }

                    if (is_numeric($num[$i])) {

                        $soma = $soma + floatval($num[$i]);
                    } else {

                        $temErro = true;
                    }
                }

                if ($temErro) {

                    echo "Digita apenas números separados por espaço<br>";
                } else {

                    echo "A soma é " . $soma . "<br>";
                }
            }
        }
    ?>
</body>
</html>
