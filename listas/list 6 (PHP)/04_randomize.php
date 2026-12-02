<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Questão 4 - randomize()</title>
</head>
<body>

    <?php
        function randomize() {
            
            echo rand(1, 100);
        }
    ?>

    <p>Número aleatório: <?php randomize(); ?></p>

</body>
</html>
