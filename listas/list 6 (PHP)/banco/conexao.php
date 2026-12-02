<?php
    mysqli_report(MYSQLI_REPORT_OFF);

    $servidor = "localhost";
    $usuarioBanco = "root";
    $senhaBanco = "";
    $nomeBanco = "treino_php";

    $conn = new mysqli($servidor, $usuarioBanco, $senhaBanco, $nomeBanco);

    if ($conn->connect_error) {
        
        die;
    }

    $conn->set_charset("utf8mb4");
