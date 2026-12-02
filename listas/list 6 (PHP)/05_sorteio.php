<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Questão 5 - Sorteio</title>
</head>
<body>
    <form action="" method="GET">
        <label for="minimo">Mínimo</label>
        <input id="minimo" type="text" name="min">
        <label for="maximo">Máximo</label>
        <input id="maximo" type="text" name="max">
        <input type="submit" value="Sortear">
    </form>

    <?php
        if (isset($_GET["min"]) && isset($_GET["max"])) {

            $minimo = trim($_GET["min"]);
            $maximo = trim($_GET["max"]);

            if ($minimo == "" || $maximo == "") {

                echo "Preencha os dois campos<br>";
            } else if (!is_numeric($minimo) || !is_numeric($maximo)) {

                echo "Digite apenas números<br>";
            } else {

                $minimo = intval($minimo);
                $maximo = intval($maximo);

                if ($minimo > $maximo) {

                    echo "O mínimo não pode ser maior que o máximo<br>";
                } else {

                    $sorteado = rand($minimo, $maximo);
                    echo "Número sorteado entre " . $minimo . " e " . $maximo . ": " . $sorteado . "<br>";
                }
            }
        }
    ?>
</body>
</html>
